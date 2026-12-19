/**
 * Nexora Aether Hero — vanilla WebGL2 animated background.
 *
 * Adapted from the Aether Hero React component. Exposes window.NexoraAetherHero
 * and auto-mounts every [data-nx-hero] element on the page.
 */
(function () {
	'use strict';

	var MOBILE_BREAKPOINT = 768;
	var MOBILE_DPR_CAP = 1.5;
	var DESKTOP_DPR_CAP = 2;

	var VERTEX_SHADER = [
		'#version 300 es',
		'precision highp float;',
		'in vec2 position;',
		'void main() { gl_Position = vec4(position, 0.0, 1.0); }'
	].join('\n');

	var FRAGMENT_SHADER = [
		'#version 300 es',
		'precision highp float;',
		'out vec4 O;',
		'uniform float time;',
		'uniform vec2 resolution;',
		'#define FC gl_FragCoord.xy',
		'#define R resolution',
		'#define T time',
		'#define S smoothstep',
		'#define MN min(R.x, R.y)',
		'',
		'float pattern(vec2 uv) {',
		'  float d = 0.0;',
		'  for (float i = 0.0; i < 3.0; i++) {',
		'    uv.x += sin(T * (1.0 + i) + uv.y * 1.5) * 0.2;',
		'    d += 0.005 / abs(uv.x);',
		'  }',
		'  return d;',
		'}',
		'',
		'vec3 scene(vec2 uv) {',
		'  vec3 col = vec3(0.0);',
		'  uv = vec2(atan(uv.x, uv.y) * 2.0 / 6.28318, -log(max(length(uv), 1e-5)) + T);',
		'  for (float i = 0.0; i < 3.0; i++) {',
		'    int k = int(mod(i, 3.0));',
		'    col[k] += pattern(uv + i * 6.0 / MN);',
		'  }',
		'  return col;',
		'}',
		'',
		'vec3 nexoraGrade(vec3 col) {',
		'  float energy = max(col.r, max(col.g, col.b));',
		'  energy = clamp(1.0 - exp(-energy * 1.35), 0.0, 1.0);',
		'  vec3 navy = vec3(0.008, 0.020, 0.070);',
		'  vec3 royal = vec3(0.024, 0.086, 0.260);',
		'  vec3 electric = vec3(0.055, 0.290, 0.980);',
		'  vec3 cyan = vec3(0.300, 0.880, 1.000);',
		'  vec3 graded = mix(navy, royal, smoothstep(0.0, 0.30, energy));',
		'  graded = mix(graded, electric, smoothstep(0.22, 0.68, energy));',
		'  graded = mix(graded, cyan, smoothstep(0.68, 1.0, energy));',
		'  return graded;',
		'}',
		'',
		'void main() {',
		'  vec2 uv = (FC - 0.5 * R) / MN;',
		'  float edge = length(uv * vec2(0.85, 1.0));',
		'  vec3 col = vec3(0.0);',
		'  float s = 12.0, e = 9e-4;',
		'  col += e / (sin(uv.x * s) * cos(uv.y * s));',
		'  uv.y += R.x > R.y ? 0.5 : 0.5 * (R.y / R.x);',
		'  col += scene(uv);',
		'  vec3 graded = nexoraGrade(col);',
		'  graded *= 1.0 - 0.32 * smoothstep(0.38, 1.0, edge);',
		'  O = vec4(graded, 1.0);',
		'}'
	].join('\n');

	function compileShader(gl, type, source) {
		var shader = gl.createShader(type);
		if (!shader) {
			throw new Error('Unable to create shader.');
		}
		gl.shaderSource(shader, source);
		gl.compileShader(shader);
		if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
			var info = gl.getShaderInfoLog(shader) || 'Unknown shader compile error';
			gl.deleteShader(shader);
			throw new Error(info);
		}
		return shader;
	}

	function createProgram(gl, vertexSource, fragmentSource) {
		var vertex = compileShader(gl, gl.VERTEX_SHADER, vertexSource);
		var fragment = compileShader(gl, gl.FRAGMENT_SHADER, fragmentSource);
		var program = gl.createProgram();

		if (!program) {
			gl.deleteShader(vertex);
			gl.deleteShader(fragment);
			throw new Error('Unable to create WebGL program.');
		}

		gl.attachShader(program, vertex);
		gl.attachShader(program, fragment);
		gl.linkProgram(program);
		gl.deleteShader(vertex);
		gl.deleteShader(fragment);

		if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
			var info = gl.getProgramInfoLog(program) || 'Unknown program link error';
			gl.deleteProgram(program);
			throw new Error(info);
		}

		return program;
	}

	function mountHero(root) {
		if (!root || root.getAttribute('data-nx-hero-ready') === 'true') {
			return null;
		}

		var canvas = root.querySelector('[data-nx-hero-canvas]');
		if (!canvas) {
			return null;
		}

		root.setAttribute('data-nx-hero-ready', 'true');

		var gl = null;
		try {
			gl = canvas.getContext('webgl2', {
				alpha: false,
				antialias: false,
				depth: false,
				stencil: false,
				powerPreference: 'high-performance'
			});
		} catch (error) {
			gl = null;
		}

		if (!gl) {
			root.classList.add('is-fallback');
			return {
				destroy: function () {
					root.classList.remove('is-fallback');
					root.removeAttribute('data-nx-hero-ready');
				}
			};
		}

		var program = null;
		var vertexArray = null;
		var buffer = null;
		var timeLocation = null;
		var resolutionLocation = null;

		var rafId = null;
		var running = false;
		var glReady = false;
		var firstFrame = false;
		var destroyed = false;
		var inView = true;
		var elapsed = 0;
		var lastTimestamp = null;

		var motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
		var reducedMotion = !!(motionQuery && motionQuery.matches);

		function resize() {
			if (!gl) {
				return;
			}

			var cap = window.innerWidth < MOBILE_BREAKPOINT ? MOBILE_DPR_CAP : DESKTOP_DPR_CAP;
			var dpr = Math.max(1, Math.min(window.devicePixelRatio || 1, cap));
			var rect = canvas.getBoundingClientRect();
			var width = Math.max(1, Math.round(rect.width * dpr));
			var height = Math.max(1, Math.round(rect.height * dpr));

			if (canvas.width !== width || canvas.height !== height) {
				canvas.width = width;
				canvas.height = height;
			}

			gl.viewport(0, 0, canvas.width, canvas.height);

			if (glReady && reducedMotion) {
				draw(elapsed);
			}
		}

		function draw(time) {
			if (!glReady || !gl || !program) {
				return;
			}

			gl.useProgram(program);
			gl.bindVertexArray(vertexArray);
			gl.uniform2f(resolutionLocation, canvas.width, canvas.height);
			gl.uniform1f(timeLocation, time);
			gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
			gl.bindVertexArray(null);

			if (!firstFrame) {
				firstFrame = true;
				root.classList.remove('is-fallback');
				root.classList.add('is-webgl');
			}
		}

		function frame(timestamp) {
			rafId = null;
			if (!running || destroyed) {
				return;
			}

			if (lastTimestamp !== null) {
				elapsed += Math.min(0.1, (timestamp - lastTimestamp) / 1000);
			}
			lastTimestamp = timestamp;

			draw(elapsed);

			if (!reducedMotion) {
				rafId = window.requestAnimationFrame(frame);
			}
		}

		function start() {
			if (running || !glReady || destroyed) {
				return;
			}
			running = true;
			lastTimestamp = null;
			rafId = window.requestAnimationFrame(frame);
		}

		function stop() {
			running = false;
			lastTimestamp = null;
			if (rafId !== null) {
				window.cancelAnimationFrame(rafId);
				rafId = null;
			}
		}

		function sync() {
			if (!glReady || destroyed) {
				return;
			}

			if (inView && !document.hidden) {
				if (reducedMotion) {
					stop();
					draw(elapsed);
				} else {
					start();
				}
			} else {
				stop();
			}
		}

		function initGL() {
			program = createProgram(gl, VERTEX_SHADER, FRAGMENT_SHADER);
			buffer = gl.createBuffer();
			vertexArray = gl.createVertexArray();

			gl.bindVertexArray(vertexArray);
			gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
			gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, 1, -1, -1, 1, 1, 1, -1]), gl.STATIC_DRAW);

			var positionLocation = gl.getAttribLocation(program, 'position');
			gl.enableVertexAttribArray(positionLocation);
			gl.vertexAttribPointer(positionLocation, 2, gl.FLOAT, false, 0, 0);
			gl.bindVertexArray(null);

			gl.useProgram(program);
			timeLocation = gl.getUniformLocation(program, 'time');
			resolutionLocation = gl.getUniformLocation(program, 'resolution');
			gl.disable(gl.DEPTH_TEST);
			gl.disable(gl.BLEND);
			gl.clearColor(0.008, 0.02, 0.07, 1);

			glReady = true;
			firstFrame = false;
			resize();
		}

		function teardownGL() {
			glReady = false;
			if (gl) {
				if (buffer) {
					gl.deleteBuffer(buffer);
				}
				if (vertexArray) {
					gl.deleteVertexArray(vertexArray);
				}
				if (program) {
					gl.deleteProgram(program);
				}
			}
			buffer = null;
			vertexArray = null;
			program = null;
			timeLocation = null;
			resolutionLocation = null;
		}

		function fallback(error) {
			if (error && window.console && typeof window.console.warn === 'function') {
				window.console.warn('[Nexora] WebGL hero disabled:', error);
			}
			stop();
			glReady = false;
			firstFrame = false;
			root.classList.remove('is-webgl');
			root.classList.add('is-fallback');
		}

		function onContextLost(event) {
			event.preventDefault();
			stop();
			teardownGL();
			root.classList.remove('is-webgl');
		}

		function onContextRestored() {
			if (destroyed) {
				return;
			}
			try {
				initGL();
				sync();
			} catch (error) {
				fallback(error);
			}
		}

		function onVisibilityChange() {
			sync();
		}

		function onMotionChange(event) {
			reducedMotion = event.matches;
			if (reducedMotion) {
				stop();
			}
			sync();
		}

		try {
			initGL();
		} catch (error) {
			fallback(error);
			return {
				destroy: function () {
					root.classList.remove('is-fallback');
					root.removeAttribute('data-nx-hero-ready');
				}
			};
		}

		var resizeObserver = null;
		if ('ResizeObserver' in window) {
			resizeObserver = new ResizeObserver(resize);
			resizeObserver.observe(canvas);
		}

		var intersectionObserver = null;
		if ('IntersectionObserver' in window) {
			intersectionObserver = new IntersectionObserver(
				function (entries) {
					inView = entries[0] ? entries[0].isIntersecting : true;
					sync();
				},
				{ threshold: 0 }
			);
			intersectionObserver.observe(root);
		}

		window.addEventListener('resize', resize, { passive: true });
		window.addEventListener('orientationchange', resize, { passive: true });
		document.addEventListener('visibilitychange', onVisibilityChange);
		canvas.addEventListener('webglcontextlost', onContextLost, false);
		canvas.addEventListener('webglcontextrestored', onContextRestored, false);

		if (motionQuery) {
			if (typeof motionQuery.addEventListener === 'function') {
				motionQuery.addEventListener('change', onMotionChange);
			} else if (typeof motionQuery.addListener === 'function') {
				motionQuery.addListener(onMotionChange);
			}
		}

		sync();

		function destroy() {
			if (destroyed) {
				return;
			}
			destroyed = true;
			stop();

			if (resizeObserver) {
				resizeObserver.disconnect();
			}
			if (intersectionObserver) {
				intersectionObserver.disconnect();
			}

			window.removeEventListener('resize', resize);
			window.removeEventListener('orientationchange', resize);
			document.removeEventListener('visibilitychange', onVisibilityChange);
			canvas.removeEventListener('webglcontextlost', onContextLost);
			canvas.removeEventListener('webglcontextrestored', onContextRestored);

			if (motionQuery) {
				if (typeof motionQuery.removeEventListener === 'function') {
					motionQuery.removeEventListener('change', onMotionChange);
				} else if (typeof motionQuery.removeListener === 'function') {
					motionQuery.removeListener(onMotionChange);
				}
			}

			if (gl && !gl.isContextLost()) {
				teardownGL();
			}

			root.classList.remove('is-webgl', 'is-fallback');
			root.removeAttribute('data-nx-hero-ready');
		}

		return {
			destroy: destroy,
			start: start,
			stop: stop
		};
	}

	function mountAll(scope) {
		var roots = (scope || document).querySelectorAll('[data-nx-hero]');
		var controllers = [];

		for (var i = 0; i < roots.length; i++) {
			var controller = mountHero(roots[i]);
			if (controller) {
				controllers.push(controller);
			}
		}

		return controllers;
	}

	if (document.readyState === 'loading') {
		document.addEventListener(
			'DOMContentLoaded',
			function () {
				mountAll(document);
			},
			{ once: true }
		);
	} else {
		mountAll(document);
	}

	window.NexoraAetherHero = {
		mount: mountHero,
		mountAll: mountAll,
		shaders: {
			vertex: VERTEX_SHADER,
			fragment: FRAGMENT_SHADER
		}
	};
})();
