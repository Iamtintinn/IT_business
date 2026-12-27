/**
 * Nexora Featured Projects — Agent Scan Carousel.
 *
 * Continuous horizontal project stream with a fixed scanner beam that wipes
 * each card from visual preview (right of beam) to semantic markup (left),
 * canvas particles, drag inertia, keyboard navigation and looping cards.
 */
(function () {
	'use strict';

	var CARD_W = 800;
	var CARD_H = 500;
	var GAP = 80;
	var PITCH = CARD_W + GAP;
	var STAGE_H = 600;
	var CARD_TOP = 80;
	var AUTO_SPEED = 42;
	var MAX_SCALE = 0.84;
	var BEAM_RATIO = 0.62;
	var MAX_PARTICLES = 110;

	function mod(value, divisor) {
		return ((value % divisor) + divisor) % divisor;
	}

	function clamp(value, min, max) {
		return value < min ? min : value > max ? max : value;
	}

	function mountScan(root) {
		if (!root || root.getAttribute('data-nx-scan-ready') === 'true') {
			return null;
		}

		var stage = root.querySelector('[data-nx-scan-stage]');
		var cardsContainer = root.querySelector('[data-nx-scan-cards]');
		var canvas = root.querySelector('[data-nx-scan-canvas]');
		var meter = root.querySelector('[data-nx-scan-meter]');
		var savedEl = root.querySelector('[data-nx-scan-saved]');
		var percentEl = root.querySelector('[data-nx-scan-percent]');

		if (!stage || !cardsContainer) {
			return null;
		}

		var baseCards = Array.prototype.slice.call(
			cardsContainer.querySelectorAll('[data-nx-scan-card]')
		);

		if (!baseCards.length) {
			return null;
		}

		var ctx = canvas ? canvas.getContext('2d') : null;
		var motionQuery = window.matchMedia
			? window.matchMedia('(prefers-reduced-motion: reduce)')
			: { matches: false };
		var reducedMotion = !!motionQuery.matches;
		var autoSpeed = AUTO_SPEED;
		var copies = 0;
		var totalSlots = 0;
		var totalW = PITCH;
		var offset = 0;
		var scale = 1;
		var stageWidth = 0;
		var stageHeight = 0;
		var beamX = 0;
		var beamVisualX = 0;
		var pinnedMode = false;
		var ready = false;
		var entries = [];
		var particles = [];
		var particleClock = 0;
		var beamHasCard = false;
		var lastActiveSlot = 0;
		var activeProgress = 0.44;
		var activeEntry = null;
		var lastMeterKey = '';
		var rafId = 0;
		var lastFrameTime = 0;
		var resizeRaf = 0;

		var dragging = false;
		var pointerId = null;
		var lastPointerX = 0;
		var lastPointerTime = 0;
		var velocity = 0;
		var tween = null;
		var cleanup = [];

		function on(target, type, handler, options) {
			target.addEventListener(type, handler, options);
			cleanup.push(function () {
				target.removeEventListener(type, handler, options);
			});
		}

		function evaluateScale() {
			var width = stage.clientWidth || root.clientWidth || window.innerWidth || 1200;
			var viewportHeight = window.innerHeight || 800;
			var byWidth = (width - 32) / CARD_W;
			var byHeight = (viewportHeight - 160) / STAGE_H;
			var next = Math.min(MAX_SCALE, byWidth, byHeight);

			return {
				width: width,
				scale: Math.max(0.3, next)
			};
		}

		function buildEntries(nextCopies) {
			var baseCount = baseCards.length;
			var wanted = baseCount * nextCopies;

			while (cardsContainer.children.length > baseCount) {
				cardsContainer.removeChild(cardsContainer.lastElementChild);
			}

			for (var i = baseCount; i < wanted; i++) {
				var clone = baseCards[i % baseCount].cloneNode(true);
				clone.setAttribute('aria-hidden', 'true');
				clone.removeAttribute('id');
				cardsContainer.appendChild(clone);
			}

			var nodes = Array.prototype.slice.call(
				cardsContainer.querySelectorAll('[data-nx-scan-card]')
			);

			entries = nodes.map(function (node, index) {
				return {
					node: node,
					slot: index,
					face: node.querySelector('[data-nx-scan-face]'),
					code: node.querySelector('[data-nx-scan-code]'),
					original: parseFloat(node.getAttribute('data-original-tokens')) || 0,
					compressed: parseFloat(node.getAttribute('data-compressed-tokens')) || 0,
					local: NaN,
					screenX: 0
				};
			});
		}

		function measureCanvas() {
			if (!canvas || !ctx) {
				return;
			}

			var rect = stage.getBoundingClientRect();
			var dpr = Math.min(2, window.devicePixelRatio || 1);
			stageWidth = rect.width || stage.clientWidth || window.innerWidth;
			stageHeight = rect.height || stage.clientHeight || 600;

			canvas.width = Math.max(1, Math.round(stageWidth * dpr));
			canvas.height = Math.max(1, Math.round(stageHeight * dpr));
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		}

		function updateMeter(progress, entry) {
			var saved = 0;
			var percent = 0;

			if (entry && entry.original > 0 && entry.compressed >= 0 && entry.compressed < entry.original) {
				var p = clamp(progress, 0, 1);
				saved = Math.round(p * (entry.original - entry.compressed));
				percent = Math.round(p * (1 - entry.compressed / entry.original) * 100);
			}

			var key = saved + '|' + percent;

			if (key === lastMeterKey) {
				return;
			}

			lastMeterKey = key;

			if (savedEl) {
				savedEl.textContent = '-' + saved.toLocaleString('en-US');
			}

			if (percentEl) {
				percentEl.textContent = percent + '% less';
			}
		}

		function render() {
			if (!entries.length || !totalW) {
				return;
			}

			var active = null;
			var top = CARD_TOP * scale;
			var pinned = CARD_W * scale > beamX - 12;
			var pad = pinned ? Math.max(0, (stageWidth - CARD_W * scale) / 2) : 0;

			for (var i = 0; i < entries.length; i++) {
				var entry = entries[i];
				var pos = mod(entry.slot * PITCH + offset, totalW) - PITCH;
				var mathScreenX = pos * scale;
				var screenX = pinned ? pad : mathScreenX;
				entry.screenX = screenX;

				entry.node.style.transform =
					'translate3d(' + screenX.toFixed(2) + 'px,' + top.toFixed(2) + 'px,0) scale(' + scale + ')';

				var localRaw = (beamX - mathScreenX) / scale;
				var local = clamp(localRaw, 0, CARD_W);

				if (!(Math.abs(local - entry.local) < 0.05)) {
					entry.local = local;

					if (entry.face) {
						var faceClip = 'inset(0px 0px 0px ' + local.toFixed(2) + 'px)';
						entry.face.style.clipPath = faceClip;
						entry.face.style.webkitClipPath = faceClip;
						entry.face.style.visibility = local < CARD_W - 0.05 ? 'visible' : 'hidden';
					}

					if (entry.code) {
						var codeClip = 'inset(0px ' + (CARD_W - local).toFixed(2) + 'px 0px 0px)';
						entry.code.style.clipPath = codeClip;
						entry.code.style.webkitClipPath = codeClip;
						entry.code.style.visibility = local > 0.05 ? 'visible' : 'hidden';
					}
				}

				if (localRaw >= 0 && localRaw <= CARD_W) {
					active = {
						entry: entry,
						progress: localRaw / CARD_W
					};
				}
			}

			beamHasCard = !!active;

			if (active) {
				lastActiveSlot = active.entry.slot;
				activeProgress = active.progress;
				activeEntry = active.entry;
			}

			pinnedMode = pinned;

			if (pinned) {
				beamVisualX = pad + activeProgress * CARD_W * scale;

				if (meter) {
					meter.style.left = beamVisualX.toFixed(2) + 'px';
				}

				for (var j = 0; j < entries.length; j++) {
					var nodeOpacity = active && entries[j].slot === active.entry.slot ? '1' : '0';
					if (entries[j].node.style.opacity !== nodeOpacity) {
						entries[j].node.style.opacity = nodeOpacity;
					}
				}
			} else {
				beamVisualX = beamX;

				for (var k = 0; k < entries.length; k++) {
					if (entries[k].node.style.opacity !== '') {
						entries[k].node.style.opacity = '';
					}
				}
			}

			if (activeEntry) {
				updateMeter(activeProgress, activeEntry);
			}
		}

		function spawnParticle(yMin, yMax) {
			if (particles.length >= MAX_PARTICLES) {
				return;
			}

			var palettes = ['125,211,252', '34,211,238', '103,232,249', '224,242,254'];

			particles.push({
				x: beamVisualX + (Math.random() - 0.5) * 6,
				y: yMin + Math.random() * (yMax - yMin),
				vx: -(24 + Math.random() * 88),
				vy: (Math.random() - 0.5) * 34 - 6,
				life: 0,
				maxLife: 0.45 + Math.random() * 0.8,
				size: 0.7 + Math.random() * 1.85,
				color: palettes[Math.floor(Math.random() * palettes.length)]
			});
		}

		function drawCanvas(now, dt) {
			if (!ctx || !canvas || !stageWidth || !stageHeight) {
				return;
			}

			ctx.clearRect(0, 0, stageWidth, stageHeight);

			var cardTop = CARD_TOP * scale;
			var cardBottom = (CARD_TOP + CARD_H) * scale;
			var y0 = Math.max(0, cardTop - 18);
			var y1 = Math.min(stageHeight, cardBottom + 18);
			var pulse = reducedMotion ? 1 : 0.86 + 0.14 * Math.sin((now / 1000) * 5.1);

			ctx.save();
			ctx.globalCompositeOperation = 'lighter';

			var glowHalf = Math.max(18, 44 * scale);
			var glow = ctx.createLinearGradient(beamVisualX - glowHalf, 0, beamVisualX + glowHalf, 0);
			glow.addColorStop(0, 'rgba(34, 211, 238, 0)');
			glow.addColorStop(0.34, 'rgba(34, 211, 238, 0.07)');
			glow.addColorStop(0.47, 'rgba(103, 232, 249, 0.34)');
			glow.addColorStop(0.5, 'rgba(240, 253, 255, ' + (0.92 * pulse).toFixed(3) + ')');
			glow.addColorStop(0.53, 'rgba(103, 232, 249, 0.34)');
			glow.addColorStop(0.66, 'rgba(34, 211, 238, 0.07)');
			glow.addColorStop(1, 'rgba(34, 211, 238, 0)');
			ctx.fillStyle = glow;
			ctx.fillRect(beamVisualX - glowHalf, y0, glowHalf * 2, y1 - y0);

			var core = ctx.createLinearGradient(0, y0, 0, y1);
			core.addColorStop(0, 'rgba(34, 211, 238, 0)');
			core.addColorStop(0.1, 'rgba(125, 211, 252, 0.38)');
			core.addColorStop(0.5, 'rgba(240, 253, 255, ' + (0.98 * pulse).toFixed(3) + ')');
			core.addColorStop(0.9, 'rgba(125, 211, 252, 0.38)');
			core.addColorStop(1, 'rgba(34, 211, 238, 0)');
			ctx.fillStyle = core;
			ctx.fillRect(beamVisualX - 1, y0, 2, y1 - y0);

			if (!reducedMotion) {
				particleClock += dt * (dragging ? 72 : 34);

				while (particleClock >= 1 && beamHasCard) {
					particleClock -= 1;
					spawnParticle(y0 + 10, y1 - 10);
				}

				if (!beamHasCard) {
					particleClock = Math.min(particleClock, 1);
				}
			} else {
				particleClock = 0;
			}

			for (var i = particles.length - 1; i >= 0; i--) {
				var p = particles[i];
				p.life += dt;

				if (p.life >= p.maxLife || p.x < -24) {
					particles.splice(i, 1);
					continue;
				}

				p.x += p.vx * dt;
				p.y += p.vy * dt;
				p.vx *= Math.pow(0.55, dt);
				p.vy *= Math.pow(0.7, dt);

				var alpha = Math.max(0, 1 - p.life / p.maxLife);
				ctx.fillStyle = 'rgba(' + p.color + ',' + (alpha * alpha * 0.78).toFixed(3) + ')';
				ctx.beginPath();
				ctx.arc(p.x, p.y, p.size * (1 + (1 - alpha) * 0.35), 0, Math.PI * 2);
				ctx.fill();
			}

			ctx.restore();
		}

		function relayout() {
			if (!entries.length) {
				buildEntries(copies || 2);
			}

			var wasReady = ready;
			var preservedSlot = lastActiveSlot;
			var preservedProgress = activeProgress;
			var metrics = evaluateScale();

			stageWidth = metrics.width;
			scale = metrics.scale;
			beamX = stageWidth * BEAM_RATIO;
			beamVisualX = beamX;

			stage.style.height = Math.round(STAGE_H * scale) + 'px';
			measureCanvas();

			var visibleDesignWidth = stageWidth / scale;
			var neededCopies = Math.max(
				2,
				Math.ceil((visibleDesignWidth + 2 * PITCH) / (baseCards.length * PITCH))
			);

			if (neededCopies !== copies) {
				copies = neededCopies;
				buildEntries(copies);
			}

			totalSlots = baseCards.length * copies;
			totalW = totalSlots * PITCH;

			for (var i = 0; i < entries.length; i++) {
				entries[i].local = NaN;
			}

			if (!wasReady) {
				var maxFaceFraction = (stageWidth - beamX - 14) / (CARD_W * scale);
				var faceFraction = clamp(maxFaceFraction, 0.24, 0.56);
				var initialProgress = CARD_W * scale > beamX - 12 ? 0.28 : 1 - faceFraction;
				offset = mod(beamX / scale - initialProgress * CARD_W + PITCH, totalW);
			} else {
				var slot = preservedSlot % totalSlots;
				offset = mod(beamX / scale - preservedProgress * CARD_W + PITCH - slot * PITCH, totalW);
			}

			if (meter) {
				var meterHeight = meter.offsetHeight || 34;
				meter.style.left = beamX.toFixed(2) + 'px';
				meter.style.top = Math.max(2, CARD_TOP * scale - meterHeight - 4).toFixed(2) + 'px';
			}

			render();

			if (!ready) {
				ready = true;
				stage.classList.add('is-ready');
			}
		}

		function scheduleRelayout() {
			if (resizeRaf) {
				return;
			}

			resizeRaf = window.requestAnimationFrame(function () {
				resizeRaf = 0;
				relayout();
			});
		}

		function onPointerDown(event) {
			if (event.pointerType === 'mouse' && event.button !== 0) {
				return;
			}

			dragging = true;
			pointerId = event.pointerId;
			velocity = 0;
			tween = null;
			lastPointerX = event.clientX;
			lastPointerTime = window.performance.now();
			stage.classList.add('is-dragging');

			if (stage.setPointerCapture) {
				try {
					stage.setPointerCapture(pointerId);
				} catch (error) {
					// Ignore capture failures from synthetic or interrupted pointers.
				}
			}
		}

		function onPointerMove(event) {
			if (!dragging || event.pointerId !== pointerId || !scale) {
				return;
			}

			var now = window.performance.now();
			var dx = (event.clientX - lastPointerX) / scale;
			var dt = Math.max(0.001, (now - lastPointerTime) / 1000);

			offset += dx;

			var instant = dx / dt;
			velocity = velocity * 0.62 + instant * 0.38;

			lastPointerX = event.clientX;
			lastPointerTime = now;
		}

		function endDrag(event) {
			if (!dragging) {
				return;
			}

			if (event && event.pointerId !== undefined && event.pointerId !== pointerId) {
				return;
			}

			dragging = false;

			if (pointerId !== null && stage.releasePointerCapture) {
				try {
					stage.releasePointerCapture(pointerId);
				} catch (error) {
					// Ignore if the browser already released the capture.
				}
			}

			pointerId = null;
			stage.classList.remove('is-dragging');

			if (reducedMotion || window.performance.now() - lastPointerTime > 140) {
				velocity = 0;
			} else {
				velocity = clamp(velocity, -3600, 3600);
			}
		}

		function onKeyDown(event) {
			if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
				return;
			}

			event.preventDefault();

			var direction = event.key === 'ArrowRight' ? -1 : 1;
			var base = tween ? tween.to : offset;
			var target = base + direction * PITCH;

			velocity = 0;

			if (reducedMotion) {
				tween = null;
				offset = target;
				render();
				return;
			}

			tween = {
				from: offset,
				to: target,
				start: window.performance.now(),
				duration: 660
			};
		}

		function onMotionChange(event) {
			reducedMotion = !!event.matches;
			velocity = 0;
			tween = null;
		}

		function frame(now) {
			rafId = window.requestAnimationFrame(frame);

			if (!lastFrameTime) {
				lastFrameTime = now;
			}

			var dt = Math.min(0.05, Math.max(0, (now - lastFrameTime) / 1000));
			lastFrameTime = now;

			if (!ready) {
				return;
			}

			if (tween) {
				var t = Math.min(1, (now - tween.start) / tween.duration);
				var eased = 1 - Math.pow(1 - t, 3);

				offset = tween.from + (tween.to - tween.from) * eased;

				if (t >= 1) {
					offset = tween.to;
					tween = null;
					offset = mod(offset, totalW);
				}
			} else if (!dragging) {
				if (!reducedMotion && Math.abs(velocity) > 6) {
					offset += velocity * dt;
					velocity *= Math.exp(-3.1 * dt);

					if (Math.abs(velocity) <= 6) {
						velocity = 0;
					}
				} else {
					velocity = 0;

					if (!reducedMotion) {
						offset -= autoSpeed * dt;

						if (offset < -totalW * 3) {
							offset = mod(offset, totalW);
						}
					}
				}
			}

			render();
			drawCanvas(now, dt);
		}

		on(stage, 'pointerdown', onPointerDown);
		on(stage, 'pointermove', onPointerMove);
		on(stage, 'pointerup', endDrag);
		on(stage, 'pointercancel', endDrag);
		on(stage, 'lostpointercapture', endDrag);
		on(stage, 'keydown', onKeyDown);
		on(window, 'resize', scheduleRelayout);
		on(document, 'dragstart', function (event) {
			if (stage.contains(event.target)) {
				event.preventDefault();
			}
		});

		if (motionQuery.addEventListener) {
			motionQuery.addEventListener('change', onMotionChange);
			cleanup.push(function () {
				motionQuery.removeEventListener('change', onMotionChange);
			});
		} else if (motionQuery.addListener) {
			motionQuery.addListener(onMotionChange);
			cleanup.push(function () {
				motionQuery.removeListener(onMotionChange);
			});
		}

		buildEntries(2);
		relayout();
		rafId = window.requestAnimationFrame(frame);
		root.setAttribute('data-nx-scan-ready', 'true');

		return {
			relayout: relayout,
			destroy: function () {
				window.cancelAnimationFrame(rafId);

				if (resizeRaf) {
					window.cancelAnimationFrame(resizeRaf);
				}

				cleanup.forEach(function (remove) {
					remove();
				});

				root.removeAttribute('data-nx-scan-ready');
				stage.classList.remove('is-ready', 'is-dragging');
			}
		};
	}

	function mountAll(scope) {
		var roots = (scope || document).querySelectorAll('[data-nx-scan]');
		var controllers = [];

		for (var i = 0; i < roots.length; i++) {
			var controller = mountScan(roots[i]);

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

	window.NexoraProjects = {
		mount: mountScan,
		mountAll: mountAll
	};
	window.NexoraScanCarousel = window.NexoraProjects;
})();
