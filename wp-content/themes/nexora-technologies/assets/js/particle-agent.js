/**
 * Nexora Particle Agent — vanilla WebGL port of the ParticleAgent React component.
 *
 * One faceless figure made of particles that shows what an AI agent is doing:
 * listening, thinking, reading, speaking and more. No dependencies.
 *
 * Exposes window.NexoraParticleAgent and auto-mounts every [data-nx-agent] element.
 * Markup:
 *   <div data-nx-agent data-nx-agent-state="idle">
 *     <canvas data-nx-agent-canvas></canvas>
 *     <div data-nx-agent-slot></div>
 *     <button data-nx-agent-state="thinking">Thinking</button>
 *   </div>
 */
(function () {
	'use strict';

	var REDUCED_QUERY = '(prefers-reduced-motion: reduce)';

	/* ───────────────────────────── Shapes ───────────────────────────── */

	function mulberry(seed) {
		var a = seed;
		return function () {
			a = (a + 0x6d2b79f5) | 0;
			var t = Math.imul(a ^ (a >>> 15), 1 | a);
			t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
			return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
		};
	}

	function clamp01(x) {
		return Math.min(1, Math.max(0, x));
	}

	function smooth(a, b, x) {
		var t = clamp01((x - a) / (b - a));
		return t * t * (3 - 2 * t);
	}

	function smoothMax(a, b, k) {
		var h = Math.max(k - Math.abs(a - b), 0) / k;
		return Math.max(a, b) + h * h * k * 0.25;
	}

	function normalize(v) {
		var l = Math.hypot(v[0], v[1], v[2]) || 1;
		return [v[0] / l, v[1] / l, v[2] / l];
	}

	function collect(count, each) {
		var pos = new Float32Array(count * 3);
		var nor = new Float32Array(count * 3);
		for (var i = 0; i < count; i++) {
			var pair = each(i);
			pos.set(pair[0], i * 3);
			nor.set(pair[1], i * 3);
		}
		return { pos: pos, nor: nor };
	}

	/* ───────────────────────────── Bust ───────────────────────────── */

	var BUST_TOP = 1;
	var BUST_BOTTOM = -1.1;
	var BUST_LIFT = 0.05;

	var NECK = 0.16;
	var SHOULDER = 1.0;
	var COLLAR = -0.1;

	function section(y) {
		var t = (y - 0.5) / 0.5;
		var hx = 0;
		var hz = 0;
		if (Math.abs(t) < 1) {
			var c = Math.sqrt(1 - t * t);
			hx = 0.37 * c * (1 + 0.3 * t);
			hz = 0.42 * c * (1 + 0.2 * t);
		}

		var bx = 0;
		var bz = 0;
		if (y < 0.3) {
			var slope = NECK + (COLLAR - y) * 1.9;
			bx = -smoothMax(-smoothMax(NECK, slope, 0.16), -SHOULDER, 0.3);
			bz = NECK + 0.14 * smooth(COLLAR, COLLAR - 0.5, y);
		}

		return {
			rx: smoothMax(hx, bx, 0.03),
			rz: smoothMax(hz, bz, 0.03),
			cz: -0.03 + 0.07 * smooth(-0.1, 0.25, y),
			n: 2 + 0.6 * smooth(COLLAR - 0.05, COLLAR - 0.55, y)
		};
	}

	function bustPoint(y, theta) {
		var s = section(y);
		var c = Math.cos(theta);
		var sn = Math.sin(theta);
		var e = 2 / s.n;
		return [
			s.rx * Math.sign(c) * Math.pow(Math.abs(c), e),
			y,
			s.cz + s.rz * Math.sign(sn) * Math.pow(Math.abs(sn), e)
		];
	}

	function buildBust(count) {
		var rand = mulberry(7);

		var STEPS = 600;
		var dy = (BUST_TOP - BUST_BOTTOM) / STEPS;
		var cdf = new Float32Array(STEPS);
		var total = 0;
		for (var i = 0; i < STEPS; i++) {
			var a = section(BUST_TOP - i * dy);
			var b = section(BUST_TOP - (i + 1) * dy);
			var girth = a.rx + a.rz + b.rx + b.rz;
			var slope = Math.hypot(dy, (b.rx + b.rz - a.rx - a.rz) / 2);
			total += girth * slope;
			cdf[i] = total;
		}

		var EPS = 0.004;

		return collect(count, function () {
			var pick = rand() * total;
			var lo = 0;
			var hi = STEPS - 1;
			while (lo < hi) {
				var mid = (lo + hi) >> 1;
				if (cdf[mid] < pick) {
					lo = mid + 1;
				} else {
					hi = mid;
				}
			}
			var y = BUST_TOP - (lo + rand()) * dy;

			var sec = section(y);
			var big = Math.max(sec.rx, sec.rz) || 1;
			var theta = 0;
			for (var tries = 0; tries < 12; tries++) {
				theta = rand() * Math.PI * 2;
				var speed = Math.hypot(sec.rx * Math.sin(theta), sec.rz * Math.cos(theta));
				if (rand() * big <= speed) {
					break;
				}
			}

			var p = bustPoint(y, theta);

			var pa = bustPoint(y, theta + EPS);
			var pb = bustPoint(y, theta - EPS);
			var pc = bustPoint(y + EPS, theta);
			var pd = bustPoint(y - EPS, theta);
			var tu = [pa[0] - pb[0], pa[1] - pb[1], pa[2] - pb[2]];
			var tv = [pc[0] - pd[0], pc[1] - pd[1], pc[2] - pd[2]];
			var n = normalize([
				tu[1] * tv[2] - tu[2] * tv[1],
				tu[2] * tv[0] - tu[0] * tv[2],
				tu[0] * tv[1] - tu[1] * tv[0]
			]);
			var out =
				p[0] * n[0] +
				(Math.max(0, y - 0.5) + 0.05) * n[1] +
				(p[2] - section(y).cz) * n[2];
			if (out < 0) {
				n = [-n[0], -n[1], -n[2]];
			}

			p[1] += BUST_LIFT;
			return [p, n];
		});
	}

	/* ───────────────────────────── Eyes ───────────────────────────── */

	var EYE = {
		x: 0.15,
		y: BUST_LIFT + 0.47,
		halfWidth: 0.066,
		halfHeight: 0.02
	};

	function buildEyes(count) {
		var rand = mulberry(83);
		return collect(count, function (i) {
			var side = i % 2 === 0 ? 1 : -1;

			var u = 0;
			var v = 0;
			do {
				u = rand() * 2 - 1;
				v = rand() * 2 - 1;
			} while (Math.abs(v) > Math.pow(1 - u * u, 0.7));

			var x = side * (EYE.x + u * EYE.halfWidth);
			var y = EYE.y + v * EYE.halfHeight + 0.012 * u;

			var sec = section(y - BUST_LIFT);
			var fx = Math.min(0.999, Math.abs(x) / sec.rx);
			var depth = Math.pow(1 - Math.pow(fx, sec.n), 1 / sec.n);
			var z = sec.cz + sec.rz * depth + 0.006;

			return [
				[x, y, z],
				normalize([x / (sec.rx * sec.rx), 0, (sec.rz * depth) / (sec.rz * sec.rz)])
			];
		});
	}

	/* ───────────────────────────── Engine ───────────────────────────── */

	var HUG_CUT = -0.72;
	var HUG_GAIN = 1;

	var VERT = `
attribute vec3 aPos;
attribute vec3 aNor;
attribute vec3 aSeed;
attribute float aKind;
attribute vec3 aArm;

uniform vec2 uCenter;
uniform vec2 uScale;
uniform float uSize;
uniform float uTime;

uniform vec2 uBody;
uniform vec2 uHead;
uniform float uRoll;
uniform vec3 uPointer;
uniform vec2 uRipple;

uniform float uListen;
uniform float uThink;
uniform float uGrid;
uniform float uRows;
uniform float uBars;
uniform float uVoice;
uniform float uEyes;
uniform float uHalo;
uniform float uHaloStyle;
uniform float uSpeak;
uniform float uGlitch;
uniform float uSleep;
uniform float uShed;
uniform float uLevel;
uniform vec2 uMouth;

uniform vec4 uArmA0;
uniform vec4 uArmA1;
uniform vec4 uArmB0;
uniform vec4 uArmB1;
uniform vec4 uArmC0;
uniform vec4 uArmC1;
uniform vec4 uRect0;
uniform vec4 uRect1;
uniform vec4 uOcc;
uniform vec2 uOccOn;
uniform vec4 uHug;
uniform vec3 uHugOn;
uniform vec3 uHugFlow;
uniform float uPx;
uniform float uDpr;
uniform float uDensity;

varying float vAlpha;
varying vec3 vColor;

const float CAMERA = 5.0;
const float CHIN = ${BUST_LIFT.toFixed(3)};
const float HUG_CUT = ${HUG_CUT.toFixed(3)};
const float HUG_SINK = 0.3;
uniform float uHugGain;
const vec2 EYE = vec2(${EYE.x.toFixed(3)}, ${EYE.y.toFixed(3)});
const vec2 EYE_HALF = vec2(${EYE.halfWidth.toFixed(3)}, ${EYE.halfHeight.toFixed(3)});

float hash(float n) {
  return fract(sin(n * 12.9898) * 43758.5453);
}

vec2 roundRect(float s, vec4 r, float k) {
  vec2 c = vec2(r.x + r.z, r.y + r.w) * 0.5;
  vec2 h = max(vec2(r.z - r.x, r.y - r.w) * 0.5, vec2(0.0001));
  k = min(k, min(h.x, h.y));
  float sx = h.x - k;
  float sy = h.y - k;
  float arc = 1.5708 * k;
  float total = 4.0 * sx + 4.0 * sy + 4.0 * arc;
  float d = fract(s) * total;
  float e1 = sy;
  float e2 = e1 + arc;
  float e3 = e2 + 2.0 * sx;
  float e4 = e3 + arc;
  float e5 = e4 + 2.0 * sy;
  float e6 = e5 + arc;
  float e7 = e6 + 2.0 * sx;
  float e8 = e7 + arc;
  vec2 q = vec2(-h.x, -sy + d - e8);
  if (d < e1) q = vec2(-h.x, d);
  else if (d < e2) q = vec2(-sx, sy) + k * vec2(cos(3.1416 - (d - e1) / k), sin(3.1416 - (d - e1) / k));
  else if (d < e3) q = vec2(-sx + d - e2, h.y);
  else if (d < e4) q = vec2(sx, sy) + k * vec2(cos(1.5708 - (d - e3) / k), sin(1.5708 - (d - e3) / k));
  else if (d < e5) q = vec2(h.x, sy - (d - e4));
  else if (d < e6) q = vec2(sx, -sy) + k * vec2(cos(-(d - e5) / k), sin(-(d - e5) / k));
  else if (d < e7) q = vec2(sx - (d - e6), -h.y);
  else if (d < e8) q = vec2(-sx, -sy) + k * vec2(cos(-1.5708 - (d - e7) / k), sin(-1.5708 - (d - e7) / k));
  return c + q;
}

vec3 turn(vec3 v, vec2 by) {
  float cy = cos(by.x);
  float sy = sin(by.x);
  float cp = cos(by.y);
  float sp = sin(by.y);
  vec3 a = vec3(cy * v.x + sy * v.z, v.y, -sy * v.x + cy * v.z);
  return vec3(a.x, cp * a.y - sp * a.z, sp * a.y + cp * a.z);
}

void main() {
  vec3 n0 = normalize(aNor + 0.0001);

  float surface = 1.0 - step(0.5, aKind);
  float isEye = step(0.5, aKind) * (1.0 - step(1.5, aKind));
  float isRing = step(1.5, aKind) * (1.0 - step(2.5, aKind));
  float isTube = step(2.5, aKind) * (1.0 - step(3.5, aKind));
  float isHand = step(3.5, aKind);
  float isLimb = isTube + isHand;

  float hy = aPos.y - CHIN;
  float head = smoothstep(0.08, 0.26, hy);
  float front = smoothstep(0.0, 0.6, n0.z);
  float around = atan(aPos.x, aPos.z);

  float glow = 0.0;
  float lift = 0.0;

  // LISTENING
  glow += uListen * head * front * 0.16;

  // RIPPLE
  float reach = distance(aPos, vec3(0.0, CHIN + 0.5, 0.35));
  float ring = exp(-pow((reach - uRipple.x * 1.7) * 8.0, 2.0)) * exp(-uRipple.x * 2.2) * uRipple.y;
  glow += ring * 0.8;
  lift += ring * 0.05;

  // THINKING
  float band = floor(hy * 10.0);
  float speed = (hash(band) - 0.5) * 5.0;
  float streak = pow(0.5 + 0.5 * sin(around * 2.0 + uTime * speed + hash(band + 7.0) * 6.283), 5.0);
  float climb = pow(0.5 + 0.5 * sin(aPos.y * 7.0 - uTime * 4.5), 10.0);
  glow += uThink * mix(climb * 0.55, streak * 1.1, head);
  lift += uThink * head * streak * 0.035 * (0.5 + aSeed.z);

  // RESEARCH
  float lat = smoothstep(0.9, 1.0, abs(sin(hy * 22.0)));
  float lon = smoothstep(0.9, 1.0, abs(sin(around * 4.0 + uTime * 0.5)));
  glow += uGrid * max(lat, lon) * mix(0.35, 1.0, head) * 0.9;

  // REVIEW
  float row = floor(aPos.y * 14.0);
  float inked = step(fract(aPos.y * 14.0), 0.3) * step(0.12, hash(row + 3.0));
  float belowChin = CHIN - aPos.y;
  float pageHalf = max(
    0.4 * smoothstep(0.1, -0.05, belowChin),
    clamp(0.16 + (belowChin - 0.1) * 1.9, 0.2, 1.0)
  );
  float across = mix(aPos.x / (pageHalf * 1.8), around / 3.7, head) + 0.5;
  float text = inked * step(0.0, across) * step(across, 0.7 + 0.3 * hash(row));
  float page = mix(front, smoothstep(-0.45, 0.0, n0.z), head);
  float pass = min(fract(uTime * 0.28) / 0.6, 1.0);
  float beamY = 1.15 - pass * 2.4;
  float beam = exp(-pow((aPos.y - beamY) * 14.0, 2.0));
  float ink = mix(0.62, 0.34, head);
  glow += uRows * page * (text * smoothstep(beamY, beamY + 0.05, aPos.y) * ink + beam * 0.5);

  // ANALYSE
  float cell = aPos.x * 8.0 + 0.5;
  float level = -1.0 + (0.45 + 0.55 * (0.5 + 0.5 * sin(uTime * 1.6 + hash(floor(cell)) * 6.283))) * 2.0;
  float inColumn = step(0.18, fract(cell));
  float cap = exp(-pow((aPos.y - level) * 18.0, 2.0));
  glow += uBars * front * inColumn * (step(aPos.y, level) * 0.4 + cap * 0.9);

  // VOICE
  float heard = distance(vec3(abs(aPos.x), aPos.yz), vec3(0.34, CHIN + 0.5, 0.0));
  float spread = pow(0.5 + 0.5 * sin(heard * 26.0 - uTime * 6.0), 4.0) * exp(-heard * 0.9);
  float entry = exp(-heard * heard * 40.0);
  glow += uVoice * (spread * (1.1 + uLevel * 1.5) + entry * (0.4 + uLevel * 0.9));
  lift += uVoice * spread * uLevel * 0.08;

  // READING
  float blinkAt = fract(uTime * 0.23);
  float shut = smoothstep(0.0, 0.03, blinkAt) * (1.0 - smoothstep(0.03, 0.09, blinkAt));
  float open = uEyes * (1.0 - 0.93 * shut);
  float stop = floor(fract(uTime * 0.42) * 5.0) / 4.0;
  float gaze = (stop - 0.5) * 0.05 * uEyes;
  vec3 home = aPos;
  if (isEye > 0.5) {
    home.y = EYE.y + (home.y - EYE.y) * open;
    home.x += gaze;
  }
  float eyeSide = sign(aPos.x - gaze + 0.0001);
  vec2 fromEye = vec2(abs(aPos.x - gaze) - EYE.x, aPos.y - EYE.y);
  vec2 eyeSq = EYE_HALF * EYE_HALF;
  float halo = exp(-(fromEye.x * fromEye.x / (3.2 * eyeSq.x) + fromEye.y * fromEye.y / (10.0 * eyeSq.y)));
  float drawn = open * exp(-(fromEye.x * fromEye.x / (2.0 * eyeSq.x) + fromEye.y * fromEye.y / (4.4 * eyeSq.y))) * front * head * surface;
  float lineX = clamp(fromEye.x, -EYE_HALF.x * 0.8, EYE_HALF.x * 0.8);
  float outer = smoothstep(EYE.x - 1.7 * EYE_HALF.x, EYE.x - 0.9 * EYE_HALF.x, abs(aPos.x - gaze));
  float bridge = exp(-(aPos.x * aPos.x / (0.5 * EYE.x * EYE.x) + fromEye.y * fromEye.y / (14.0 * eyeSq.y)));
  home.x += eyeSide * (lineX - fromEye.x) * drawn * 0.55 * outer;
  home.y -= fromEye.y * drawn * 0.55 * outer;
  glow += drawn * 0.7 + open * (halo * 0.45 + bridge * 0.22) * front * head * surface;
  lift -= open * halo * outer * front * head * 0.03;
  vec2 inEye = vec2(abs(aPos.x) - EYE.x, aPos.y - EYE.y) / EYE_HALF;
  float core = exp(-(inEye.x * inEye.x * 1.1 + inEye.y * inEye.y * 2.6));

  // SPEAKING
  float spoken = step(0.0, uMouth.x);
  float babble = abs(sin(uTime * 7.0) * sin(uTime * 2.3 + 1.0)) * (0.6 + 0.4 * sin(uTime * 13.0));
  float mouthHalf = mix(0.21, 0.085 * mix(1.0, uMouth.y, 0.35), spoken);
  float mouthX = aPos.x / mouthHalf;
  float lips = max(0.0, 1.0 - abs(mouthX));
  float waveform = (0.01 + 0.075 * babble * abs(sin(aPos.x * 46.0 + uTime * 9.0))) * lips;
  float slit = (0.005 + 0.024 * max(uMouth.x, 0.0)) * max(0.0, 1.0 - mouthX * mouthX);
  float wave = mix(waveform, slit, spoken);
  float mouthY = abs(aPos.y - (CHIN + 0.3));
  glow += uSpeak * step(mouthY, wave) * front * surface * mix(1.3, 0.6, spoken);

  // ERROR
  float slice = floor(aPos.y * 16.0);
  float beat = floor(uTime * 7.0);
  float slip = (hash(slice + beat * 1.7) - 0.5) * step(0.72, hash(slice * 3.1 + beat));
  home.x += uGlitch * slip * 0.22 * surface;
  glow += uGlitch * abs(slip) * 0.9;

  // ASLEEP
  home *= 1.0 + uSleep * 0.012 * sin(uTime * 1.2);

  // STREAMING
  float leaving = uShed * step(aSeed.x, 0.32) * head * surface * smoothstep(0.1, 0.3, abs(aPos.x));
  float trip = fract(uTime * 0.25 + aSeed.y);
  home += leaving * 0.9 * vec3(
    sign(aPos.x) * trip * (0.5 + aSeed.z),
    trip * trip * 0.35 + (aSeed.z - 0.5) * trip * 0.3,
    (aSeed.x - 0.16) * trip
  );
  glow += leaving * (1.0 - trip) * 0.6;
  float fade = 1.0 - leaving * trip;

  // HALO
  float isDisc = step(0.5, uHaloStyle) * step(uHaloStyle, 1.5);
  float isComet = step(1.5, uHaloStyle) * step(uHaloStyle, 2.5);
  float isCrown = step(2.5, uHaloStyle);
  float ringTip = 0.22 - 0.02 * isDisc - 0.14 * isCrown;
  float ringSwing = uTime * (0.45 - 0.15 * isDisc - 0.2 * isComet - 0.15 * isCrown);
  vec3 ringAxis = vec3(sin(ringTip) * cos(ringSwing), cos(ringTip), sin(ringTip) * sin(ringSwing));
  vec3 ringU = normalize(cross(vec3(0.0, 1.0, 0.0), ringAxis));
  vec3 ringV = cross(ringAxis, ringU);
  vec3 ringC = vec3(0.0, CHIN + 1.17 + 0.04 * isDisc + 0.03 * isCrown + 0.015 * sin(uTime * 0.9), 0.0);
  float ringR = uHalo * (0.42 + 0.08 * isDisc - 0.15 * isCrown);
  float ringHalf = 0.016 + 0.08 * isDisc - 0.004 * isCrown;
  float cometSpeed = 0.32;

  vec3 fromRing = aPos - ringC;
  float off = dot(fromRing, ringAxis);
  vec3 inPlane = fromRing - off * ringAxis;
  float gap = max(abs(length(inPlane) - ringR) - ringHalf, 0.0);
  float shine = exp(-(gap * gap + off * off) / 0.03);
  float castTail = pow(fract(atan(dot(inPlane, ringV), dot(inPlane, ringU)) / 6.283 - uTime * cometSpeed), 2.5);
  glow += uHalo * surface * shine * mix(0.45, 1.3 * castTail, isComet);

  float trail = 0.0;
  if (isRing > 0.5) {
    float angle = aSeed.x * 6.283;
    float acrossRing = aSeed.y * 2.0 - 1.0;
    float run = fract(aSeed.x - uTime * cometSpeed);
    float tail = pow(run, 2.5);
    float width = ringHalf * mix(1.0, (0.25 + 1.5 * tail) * sqrt(smoothstep(1.0, 0.965, run)), isComet);
    float radius = ringR + uHalo * acrossRing * width;
    home = ringC
      + radius * (cos(angle) * ringU + sin(angle) * ringV)
      + ringAxis * (aSeed.z - 0.5) * 0.008;

    float body = 1.0 - acrossRing * acrossRing;
    float bandLight = body * (0.7 + 0.2 * sin(angle - uTime * 1.1));
    float groove = smoothstep(-0.2, 0.3, sin(acrossRing * 11.0 + 1.0));
    float disc = (0.05 + 0.17 * groove) * (1.0 - 0.45 * aSeed.y) * smoothstep(1.0, 0.8, abs(acrossRing));
    float comet = body * (0.04 + 1.5 * tail);
    float crown = body * (0.8 + 0.15 * sin(uTime * 1.6));
    trail = uHalo * mix(mix(mix(bandLight, disc, isDisc), comet, isComet), crown, isCrown);

    vec2 inHead = vec2(home.x / 0.48, (home.y - CHIN - 0.52) / 0.56);
    float hidden = smoothstep(0.02, -0.06, home.z) * smoothstep(1.0, 0.86, dot(inHead, inHead));
    trail *= (1.0 - hidden) * mix(0.55, 1.0, smoothstep(-0.3, 0.2, home.z));
  }

  // LIMBS
  float side = aArm.z;
  float sx = 1.0 - 2.0 * side;
  vec4 armA = mix(uArmA0, uArmA1, side);
  vec4 armB = mix(uArmB0, uArmB1, side);
  vec4 armC = mix(uArmC0, uArmC1, side);
  vec4 armR = mix(uRect0, uRect1, side);
  vec2 shoulder = turn(vec3(sx * 0.8, CHIN - 0.66, 0.0), uBody).xy;
  vec2 restHand = shoulder + vec2(sx * 0.12, -1.1);
  vec2 hand = mix(restHand, armA.xy, armA.z);
  vec2 limb = hand - shoulder;
  float reachLen = max(length(limb), 0.0001);
  vec2 outward = vec2(-limb.y, limb.x) / reachLen * sx;
  vec2 elbow = (shoulder + hand) * 0.5 + outward * mix(0.06, armA.w, armA.z) * reachLen;
  float along = aArm.x;
  vec2 spine = mix(mix(shoulder, elbow, along), mix(elbow, hand, along), along);
  vec2 heading = normalize(mix(elbow - shoulder, hand - elbow, along) + 0.00001);
  vec2 sideways = vec2(-heading.y, heading.x);
  float phi = aArm.y * 6.283;
  float girth = mix(0.075, 0.05, along);
  vec3 tubeP = vec3(spine + sideways * cos(phi) * girth, 0.05 + sin(phi) * girth);
  vec3 tubeN = vec3(sideways * cos(phi), sin(phi));

  vec3 knotDir = normalize(aSeed - 0.5 + 0.0001);
  vec3 knot = knotDir * 0.05 * pow(aArm.y, 0.33);
  vec2 handP = hand + knot.xy;
  float dusty = step(0.45, aSeed.x) * armC.x;
  float lineW = smoothstep(along * 0.5, along * 0.5 + 0.5, armB.z) * (1.0 - dusty);
  vec2 run = armB.xy - hand;
  vec2 runN = vec2(-run.y, run.x) / max(length(run), 0.0001);
  float glowGrain = step(aSeed.z, 0.25);
  vec2 lineP = hand + run * along + runN * (aArm.y - 0.5) * uPx * mix(2.2, 16.0, glowGrain);
  float ringW = smoothstep(along * 0.6, along * 0.6 + 0.4, armB.w);
  vec2 ringP = roundRect(along + 0.01 * sin(uTime * 0.6), armR, 10.0 * uPx)
    + (vec2(aArm.y, aSeed.z) - 0.5) * uPx * 4.0;
  float age = fract(uTime * 1.3 + aSeed.y * 5.0);
  vec2 puff = (vec2(aSeed.z, aArm.y) - 0.5) * 2.0;
  vec2 dustP = hand + (puff * 14.0 + vec2(-22.0, 12.0) * age) * age * uPx;
  vec2 extP = mix(mix(handP, lineP, lineW), ringP, ringW);
  extP = mix(extP, dustP, dusty);

  vec3 drift = vec3(
    sin(uTime * (0.5 + aSeed.x) + aSeed.y * 6.283),
    cos(uTime * (0.4 + aSeed.y) + aSeed.z * 6.283),
    sin(uTime * (0.45 + aSeed.z) + aSeed.x * 6.283)
  );
  vec3 p = home + (drift * 0.007 + n0 * lift) * surface;

  float bend = smoothstep(-0.05, 0.3, hy);
  vec3 pivot = vec3(0.0, CHIN + 0.02, 0.0);
  p = turn(p - pivot, uHead * bend);
  vec3 n = turn(n0, uHead * bend);
  float cr = cos(uRoll * bend);
  float sr = sin(uRoll * bend);
  p = vec3(cr * p.x - sr * p.y, sr * p.x + cr * p.y, p.z) + pivot;
  n = vec3(cr * n.x - sr * n.y, sr * n.x + cr * n.y, n.z);
  p = turn(p, uBody);
  n = turn(n, uBody);

  vec3 limbP = mix(tubeP + vec3(drift.xy * 0.004, 0.0), vec3(extP, knot.z * (1.0 - max(lineW, ringW))), isHand) + aPos;
  p = mix(p, limbP, isLimb);
  n = mix(n, mix(tubeN, knotDir, isHand), isLimb);

  const float FILLET_X = 0.4;
  const float FILLET_Y = 0.26;
  const float BUST_HALF = 1.1;
  float filletU = clamp(1.0 - (p.y - HUG_CUT) / FILLET_Y, 0.0, 1.0);
  float flare = FILLET_X * (1.0 - sqrt(1.0 - filletU * filletU));
  p.x *= 1.0 + flare / BUST_HALF * surface * (1.0 - isLimb) * uHugOn.x;

  float persp = CAMERA / (CAMERA - p.z);
  vec2 screen = p.xy * persp;

  // THE HUG
  float hugPick = fract(aSeed.x * 17.3 + aSeed.y * 5.1);
  float hugGrain = surface * max(step(aPos.y, HUG_CUT - HUG_SINK), step(hugPick, 0.26));
  vec2 hugMid = vec2(uHug.x + uHug.z, uHug.y + uHug.w) * 0.5;
  vec2 hugHalf = max(vec2(uHug.z - uHug.x, uHug.y - uHug.w) * 0.5, vec2(0.0001));
  float hugK = min(uHugFlow.z, min(hugHalf.x, hugHalf.y));
  float hugPer = 4.0 * (hugHalf.x - hugK) + 4.0 * (hugHalf.y - hugK) + 6.2832 * hugK;
  float hugTop = ((hugHalf.y - hugK) + 1.5708 * hugK + (hugHalf.x - hugK)) / hugPer;
  float hugTurn = fract(aSeed.y * 3.7 + aSeed.z);
  float hugGo = clamp(uHugOn.x * 1.6 - hugTurn * 0.6, 0.0, 1.0);
  float hugSide = mix(-1.0, 1.0, step(0.0, aPos.x));
  float hugFrom = clamp(abs(aPos.x) / (hugPer * 0.5), 0.0, 1.0);
  float hugTo = fract(abs(aSeed.x - 0.5) * 2.0 + uHugFlow.y * 0.016);
  float hugFar = mix(hugFrom, hugTo, smoothstep(0.25, 1.0, hugGo));
  float hugW = hugGrain * smoothstep(0.0, 0.3, hugGo);
  float hugSoft = step(aSeed.z, 0.4);
  vec2 hugJit = vec2(sin(aSeed.y * 91.7), cos(aSeed.y * 57.3)) * fract(aSeed.z * 7.31);
  vec2 hugP = roundRect(hugTop + hugSide * hugFar * 0.5, uHug, uHugFlow.z);
  vec2 hugQ = (hugP - hugMid) / hugHalf;
  float hugUpright = step(abs(hugQ.y), abs(hugQ.x));
  vec2 hugIn = -mix(vec2(0.0, sign(hugQ.y)), vec2(sign(hugQ.x), 0.0), hugUpright);
  hugIn *= mix(1.0, 0.0, (1.0 - hugUpright) * step(0.0, hugQ.y));
  float hugDeep = fract(aSeed.z * 23.7);
  hugDeep *= hugDeep;
  hugP += (hugJit * mix(1.4, mix(3.5, 7.0, uHugFlow.x), hugSoft) + drift.xy * 1.2 * uHugFlow.x
    + hugIn * hugSoft * hugDeep * mix(16.0, 24.0, uHugFlow.x)) * uPx;
  float scanW = uHugOn.y * step(0.84, aSeed.z);
  float scanWake = step(aSeed.y, 0.45) * fract(aSeed.y * 13.7);
  vec2 scanP = vec2(mix(uHug.x, uHug.z, fract(aSeed.x * 3.0 + aSeed.y)), uHugOn.z)
    + vec2(0.0, (hugJit.y * 1.2 + scanWake * 30.0) * uPx);
  hugP = mix(hugP, scanP, scanW);
  screen = mix(screen, hugP, hugW);

  // POINTER
  vec2 away = screen - uPointer.xy;
  float near = exp(-dot(away, away) * 14.0) * uPointer.z * (1.0 - isLimb);
  screen += normalize(away + 0.0001) * near * 0.09;

  gl_Position = vec4(uCenter + screen * uScale, 0.0, 1.0);

  // LIGHTING
  vec3 toCamera = normalize(vec3(-p.xy, CAMERA - p.z));
  float facing = dot(n, toCamera);
  float rim = pow(1.0 - clamp(abs(facing), 0.0, 1.0), 2.4);
  float key = max(dot(n, normalize(vec3(-0.5, 0.8, 0.55))), 0.0);
  float bounce = max(dot(n, normalize(vec3(0.0, -0.85, 0.5))), 0.0);
  float light = 0.07 + 0.45 * key * key + 1.1 * rim + 0.7 * pow(bounce, 3.0);
  light *= 1.0 - 0.3 * max(max(uGrid, uRows), max(uBars, max(uThink, max(uVoice, uEyes))));
  light += glow + near * 0.45;
  light = mix(light, 0.8 * open * core, isEye);
  light *= mix(1.0, 0.3 + 0.14 * sin(uTime * 1.2), uSleep);
  light *= fade;
  light *= mix(0.1, 1.0, smoothstep(-0.2, 0.15, facing));
  float hemY = mix(aPos.y, mix(tubeP.y, hand.y, isHand), isLimb);
  float hem = smoothstep(-1.0, -0.3, hemY);
  hem = mix(hem, smoothstep(-0.92, -0.62, hemY), uRows);
  float heldDepth = (HUG_CUT - p.y) / HUG_SINK;
  float heldOval = length(vec2(p.x / (BUST_HALF + FILLET_X), max(heldDepth, 0.0)));
  float heldHem = mix(mix(0.6, 1.0, smoothstep(HUG_CUT, HUG_CUT + 0.3, hemY)),
    0.6 * (1.0 - smoothstep(0.15, 1.0, heldOval)), step(0.0, heldDepth));
  hem = mix(hem, max(hem * step(heldDepth, 0.0), heldHem), uHugOn.x * surface);
  float reaching = smoothstep(0.0, 0.25, armA.z);
  light *= mix(hem, mix(hem, 1.0, armA.z) * reaching, isLimb);
  light *= 0.85 + 0.15 * sin(uTime * 1.3 + aSeed.x * 40.0);
  light = mix(light, trail, isRing);
  light *= mix(uDensity, 1.0, isHand);
  float lineLight = mix(0.85, 0.16, glowGrain);
  float ringLight = 0.42 + 0.2 * sin(uTime * 2.2 + along * 18.0);
  float handLight = mix(light * 0.22, mix(lineLight, ringLight, ringW), max(lineW, ringW));
  handLight = mix(handLight, (1.0 - age) * 0.75, dusty);
  light = mix(light, handLight, isHand);

  float hugDense = clamp(hugPer / uPx / 2400.0, 0.3, 1.8) * uHugGain;
  float hugLight = (0.3 + 0.18 * uHugFlow.x * sin(hugFar * 16.0 - uHugFlow.y * 2.2)) * mix(1.0, 0.3 * (1.0 - hugDeep), hugSoft) * hugDense;
  hugLight *= mix(1.0, smoothstep(0.0, 0.05, hugTo) * smoothstep(1.0, 0.95, hugTo), uHugFlow.x);
  hugLight = mix(0.5, hugLight, smoothstep(0.5, 1.0, hugGo));
  hugLight = mix(hugLight, mix(0.5, 0.16 * (1.0 - scanWake), step(0.001, scanWake)), scanW);
  float hugUnder = (1.0 - hugUpright) * step(0.0, hugQ.y)
    * smoothstep(BUST_HALF + FILLET_X + 0.1, BUST_HALF - 0.1, abs(hugP.x)) * (1.0 - scanW);
  hugLight *= 1.0 - 0.85 * hugUnder;
  light = mix(light, hugLight, hugW);

  float inside = step(uOcc.x, screen.x) * step(screen.x, uOcc.z) * step(uOcc.w, screen.y) * step(screen.y, uOcc.y);
  vec4 core4 = uOcc + vec4(uOccOn.y, -uOccOn.y, -uOccOn.y, uOccOn.y);
  float deep = step(core4.x, screen.x) * step(screen.x, core4.z) * step(core4.w, screen.y) * step(screen.y, core4.y);
  light *= 1.0 - mix(inside * uOccOn.x * (1.0 - hugW), deep * armC.z, isLimb);

  vColor = mix(vec3(1.0), vec3(1.0, 0.72, 0.44), armC.y * isHand);

  float bodySize = max(1.0, uSize * (0.8 + 0.7 * light) * persp * (0.75 + 0.5 * aSeed.y) * (1.0 + isRing * (1.0 + 3.0 * isDisc)));
  float fxSize = uDpr * (1.0 + 0.8 * aSeed.y);
  gl_PointSize = mix(bodySize, max(bodySize, fxSize), isHand * max(max(lineW, ringW), dusty));
  gl_PointSize = mix(gl_PointSize, fxSize, hugW);
  vAlpha = clamp(light, 0.0, 1.0);
}
`;

	var FRAG = `
precision mediump float;
varying float vAlpha;
varying vec3 vColor;

void main() {
  float d = length(gl_PointCoord - 0.5);
  float a = smoothstep(0.5, 0.25, d) * vAlpha;
  gl_FragColor = vec4(vColor * a, a);
}
`;

	var PATTERNS = {
		listening: 'uListen',
		thinking: 'uThink',
		research: 'uGrid',
		review: 'uRows',
		analyse: 'uBars',
		voice: 'uVoice',
		reading: 'uEyes',
		halo: 'uHalo',
		speaking: 'uSpeak',
		error: 'uGlitch',
		asleep: 'uSleep',
		streaming: 'uShed'
	};

	var POSE = {
		listening: { yaw: 0, pitch: 0.16, roll: 0, follow: 0.5 },
		thinking: { yaw: 0.34, pitch: -0.16, roll: 0, follow: 0.15 },
		voice: { yaw: 0, pitch: 0.05, roll: 0.12, follow: 0.2 },
		reading: { yaw: 0, pitch: 0.1, roll: 0, follow: 0.45 },
		halo: { yaw: 0, pitch: -0.06, roll: 0, follow: 0.6 },
		error: { yaw: 0, pitch: 0.04, roll: -0.1, follow: 0.3 },
		asleep: { yaw: 0, pitch: 0.34, roll: 0.1, follow: 0 },
		streaming: { yaw: 0.25, pitch: -0.04, roll: 0, follow: 0.3 }
	};
	var REST = { yaw: 0, pitch: 0, roll: 0, follow: 1 };

	function compile(gl, type, source) {
		var shader = gl.createShader(type);
		if (!shader) {
			return null;
		}
		gl.shaderSource(shader, source);
		gl.compileShader(shader);
		return gl.getShaderParameter(shader, gl.COMPILE_STATUS) ? shader : null;
	}

	function clamp(x, lo, hi) {
		return Math.min(hi, Math.max(lo, x));
	}

	function createFigure(canvas, options) {
		var opts = options || {};
		var reduced = !!opts.reduced;
		var pointer = opts.pointer;
		var level = opts.level;
		var rig = opts.rig;
		var mouth = opts.mouth;

		var gl = canvas.getContext('webgl', {
			alpha: true,
			antialias: false,
			premultipliedAlpha: true
		});
		if (!gl) {
			return null;
		}

		var vert = compile(gl, gl.VERTEX_SHADER, VERT);
		var frag = compile(gl, gl.FRAGMENT_SHADER, FRAG);
		var program = gl.createProgram();
		if (!vert || !frag || !program) {
			return null;
		}
		gl.attachShader(program, vert);
		gl.attachShader(program, frag);
		gl.linkProgram(program);
		if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
			return null;
		}
		gl.useProgram(program);

		var surface = window.innerWidth < 640 ? 30000 : 70000;
		var eyes = 2400;
		var rings = 18000;
		var tube = 3600;
		var handGrains = 5000;
		var limbs = 2 * (tube + handGrains);
		var count = surface + eyes + rings + limbs;
		var limbStart = surface + eyes + rings;

		var bust = buildBust(surface);
		var eyeShape = buildEyes(eyes);
		var target = {
			pos: new Float32Array(count * 3),
			nor: new Float32Array(count * 3)
		};
		target.pos.set(bust.pos);
		target.pos.set(eyeShape.pos, surface * 3);
		target.nor.set(bust.nor);
		target.nor.set(eyeShape.nor, surface * 3);
		for (var ri = surface + eyes; ri < limbStart; ri++) {
			target.pos[ri * 3 + 1] = BUST_LIFT + 0.86;
			target.nor[ri * 3 + 1] = 1;
		}
		var kind = new Float32Array(count);
		kind.fill(1, surface, surface + eyes);
		kind.fill(2, surface + eyes, limbStart);

		var arm = new Float32Array(count * 3);
		for (var side = 0; side < 2; side++) {
			var base = limbStart + side * (tube + handGrains);
			for (var li = 0; li < tube + handGrains; li++) {
				var at = base + li;
				var isHand = li >= tube;
				kind[at] = isHand ? 4 : 3;
				arm[at * 3] = isHand
					? (li - tube + Math.random()) / handGrains
					: Math.random();
				arm[at * 3 + 1] = Math.random();
				arm[at * 3 + 2] = side;
				var angle = Math.random() * Math.PI * 2;
				target.nor[at * 3] = Math.cos(angle);
				target.nor[at * 3 + 1] = Math.sin(angle);
			}
		}

		var pos = new Float32Array(count * 3);
		var nor = new Float32Array(count * 3);
		var vel = new Float32Array(count * 3);
		var stiff = new Float32Array(count);
		var seed = new Float32Array(count * 3);

		for (var i = 0; i < count; i++) {
			stiff[i] = 14 + Math.random() * 26;
			for (var k = 0; k < 3; k++) {
				seed[i * 3 + k] = Math.random();
			}
		}

		nor.set(target.nor);
		if (reduced) {
			pos.set(target.pos);
		} else {
			for (var pi = 0; pi < count * 3; pi++) {
				pos[pi] = (Math.random() - 0.5) * 6;
			}
		}

		var buffers = [];
		function attribute(name, data, usage, size) {
			var buffer = gl.createBuffer();
			var location = gl.getAttribLocation(program, name);
			gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
			gl.bufferData(gl.ARRAY_BUFFER, data, usage);
			gl.enableVertexAttribArray(location);
			gl.vertexAttribPointer(location, size || 3, gl.FLOAT, false, 0, 0);
			buffers.push(buffer);
			return buffer;
		}

		var posBuffer = attribute('aPos', pos, gl.DYNAMIC_DRAW);
		attribute('aNor', nor, gl.STATIC_DRAW);
		attribute('aSeed', seed, gl.STATIC_DRAW);
		attribute('aKind', kind, gl.STATIC_DRAW, 1);
		attribute('aArm', arm, gl.STATIC_DRAW);

		function uniform(name) {
			return gl.getUniformLocation(program, name);
		}
		var uCenter = uniform('uCenter');
		var uScale = uniform('uScale');
		var uSize = uniform('uSize');
		var uTime = uniform('uTime');
		var uBody = uniform('uBody');
		var uHead = uniform('uHead');
		var uRoll = uniform('uRoll');
		var uPointer = uniform('uPointer');
		var uRipple = uniform('uRipple');
		var uLevel = uniform('uLevel');
		var uMouth = uniform('uMouth');
		var uHaloStyle = uniform('uHaloStyle');
		var uArm = ['uArmA0', 'uArmA1', 'uArmB0', 'uArmB1', 'uArmC0', 'uArmC1', 'uRect0', 'uRect1'].map(uniform);
		var uOcc = uniform('uOcc');
		var uOccOn = uniform('uOccOn');
		var uHug = uniform('uHug');
		var uHugOn = uniform('uHugOn');
		var uHugFlow = uniform('uHugFlow');
		var hugPhase = 0;
		var uHugGain = uniform('uHugGain');
		var uPx = uniform('uPx');
		var uDpr = uniform('uDpr');
		var uDensity = uniform('uDensity');
		var patternNames = Object.keys(PATTERNS);
		var patternUniforms = patternNames.map(function (name) {
			return uniform(PATTERNS[name]);
		});
		var weights = patternNames.map(function () {
			return 0;
		});

		gl.disable(gl.DEPTH_TEST);
		gl.enable(gl.BLEND);
		gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
		gl.clearColor(0, 0, 0, 0);

		var state = 'idle';
		var frame = { width: 0, height: 0, cx: 0, cy: 0, unit: 100 };
		var dpr = 1;
		var time = 0;

		var headYaw = 0;
		var headPitch = 0;
		var headRoll = 0;
		var follow = 1;
		var lookX = 0;
		var lookY = 0;
		var pointerX = 0;
		var pointerY = 0;
		var presence = 0;
		var rippleAge = 100;
		var rippleStrength = 0;
		var loud = 0;

		function step(dt) {
			var damp = Math.exp(-dt * 7);
			var tp = target.pos;
			for (var si = 0; si < count; si++) {
				var kk = stiff[si] * dt;
				for (var j = si * 3, end = j + 3; j < end; j++) {
					var v = (vel[j] + (tp[j] - pos[j]) * kk) * damp;
					vel[j] = v;
					pos[j] += v * dt;
				}
			}

			var ease = Math.min(1, dt * 2.6);
			patternNames.forEach(function (name, index) {
				weights[index] += ((state === name ? 1 : 0) - weights[index]) * ease;
			});
			var pose = POSE[state] || REST;
			headYaw += (pose.yaw - headYaw) * ease;
			headPitch += (pose.pitch - headPitch) * ease;
			headRoll += (pose.roll - headRoll) * ease;
			follow += (pose.follow - follow) * ease;

			var heard = state === 'voice' && level ? clamp(level.current, 0, 1) : 0;
			loud += (heard - loud) * Math.min(1, dt * (heard > loud ? 20 : 6));

			var ptr = pointer ? pointer.current : { x: 0, y: 0, on: false };
			var rect = canvas.getBoundingClientRect();
			var ux = (ptr.x - rect.left - frame.cx) / frame.unit;
			var uy = -(ptr.y - rect.top - frame.cy) / frame.unit;
			presence += ((ptr.on ? 1 : 0) - presence) * Math.min(1, dt * 5);
			if (ptr.on) {
				var quick = Math.min(1, dt * 12);
				pointerX += (ux - pointerX) * quick;
				pointerY += (uy - pointerY) * quick;
			}
			var lazy = Math.min(1, dt * 3);
			lookX += ((ptr.on ? clamp(ux / 3.5, -1, 1) : 0) - lookX) * lazy;
			lookY += ((ptr.on ? clamp(-uy / 3, -1, 1) : 0) - lookY) * lazy;

			rippleAge += dt;
		}

		function place() {
			var r = rig && rig.current;
			if (r) {
				frame.cx = r.x;
				frame.cy = r.y;
				frame.unit = Math.max(1, r.u);
			}
			var width = frame.width;
			var height = frame.height;
			var cx = frame.cx;
			var cy = frame.cy;
			var unit = frame.unit;
			gl.uniform2f(uCenter, (cx / width) * 2 - 1, 1 - (cy / height) * 2);
			gl.uniform2f(uScale, (unit * 2) / width, (unit * 2) / height);
			gl.uniform1f(uSize, Math.max(1, unit * 0.0052) * dpr);
			gl.uniform1f(uPx, 1 / unit);
			gl.uniform1f(uDpr, dpr);
			gl.uniform1f(uDensity, clamp(Math.pow(unit / 150, 0.9), 0.16, 1));
			gl.uniform1f(uHugGain, HUG_GAIN);

			var ux = function (px) {
				return (px - cx) / unit;
			};
			var uy = function (py) {
				return -(py - cy) / unit;
			};
			if (!r) {
				for (var ui = 0; ui < uArm.length; ui++) {
					gl.uniform4f(uArm[ui], 0, 0, 0, 0);
				}
				gl.uniform2f(uOccOn, 0, 0);
				gl.uniform3f(uHugOn, 0, 0, 0);
				gl.uniform3f(uHugFlow, 0, 0, 14 / unit);
				return;
			}
			['r', 'l'].forEach(function (p, index) {
				var v = function (key) {
					var value = r[p + key];
					return typeof value === 'number' ? value : 0;
				};
				gl.uniform4f(uArm[index], ux(v('Hx')), uy(v('Hy')), v('Reach'), v('Bend'));
				gl.uniform4f(uArm[2 + index], ux(v('Ex')), uy(v('Ey')), v('Line'), v('Ring'));
				gl.uniform4f(uArm[4 + index], v('Dust'), v('Warm'), v('Occlude'), 0);
				gl.uniform4f(uArm[6 + index], ux(v('RectL')), uy(v('RectT')), ux(v('RectR')), uy(v('RectB')));
			});
			gl.uniform4f(uOcc, ux(r.occL), uy(r.occT), ux(r.occR), uy(r.occB));
			gl.uniform2f(uOccOn, r.occOn, r.occInset / unit);
			gl.uniform4f(uHug, ux(r.hugL), uy(r.hugT), ux(r.hugR), uy(r.hugB));
			gl.uniform3f(uHugOn, r.hug, r.hugScan, uy(r.hugScanY));
			gl.uniform3f(uHugFlow, r.hugFlow != null ? r.hugFlow : 0, hugPhase, (r.hugRad != null ? r.hugRad : 14) / unit);
		}

		function draw() {
			if (!frame.width) {
				return;
			}
			gl.clear(gl.COLOR_BUFFER_BIT);
			place();
			gl.uniform1f(uTime, time);
			var r = rig && rig.current;
			gl.uniform2f(
				uHead,
				headYaw + lookX * 0.5 * follow + (r ? r.yaw : 0),
				headPitch + lookY * 0.24 * follow + (r ? r.pitch : 0)
			);
			gl.uniform2f(
				uBody,
				lookX * 0.12 * follow + Math.sin(time * 0.4) * 0.05,
				lookY * 0.05 * follow + Math.sin(time * 0.31) * 0.02
			);
			gl.uniform1f(uRoll, headRoll + (r ? r.roll : 0));
			gl.uniform1f(uLevel, loud);
			var lipsNow = mouth && mouth.current;
			gl.uniform2f(uMouth, lipsNow ? clamp(lipsNow.open, 0, 1) : -1, lipsNow ? lipsNow.wide : 1);
			gl.uniform3f(uPointer, pointerX, pointerY, presence);
			gl.uniform2f(uRipple, rippleAge, rippleStrength);
			patternUniforms.forEach(function (location, index) {
				gl.uniform1f(location, weights[index]);
			});
			gl.bindBuffer(gl.ARRAY_BUFFER, posBuffer);
			gl.bufferSubData(gl.ARRAY_BUFFER, 0, pos);
			gl.drawArrays(gl.POINTS, 0, count);
		}

		var raf = 0;
		var last = 0;
		function tick(now) {
			var dt = Math.min(0.033, (now - last) / 1000);
			last = now;
			time += dt;
			var currentRig = rig && rig.current;
			hugPhase += dt * clamp(currentRig && currentRig.hugFlow != null ? currentRig.hugFlow : 0, 0, 1);
			step(dt);
			draw();
			raf = requestAnimationFrame(tick);
		}
		function start() {
			if (raf || reduced) {
				return;
			}
			last = performance.now();
			raf = requestAnimationFrame(tick);
		}
		function stop() {
			cancelAnimationFrame(raf);
			raf = 0;
		}

		var watcher = null;
		if ('IntersectionObserver' in window) {
			watcher = new IntersectionObserver(function (entries) {
				var entry = entries[0];
				if (entry && entry.isIntersecting) {
					start();
				} else {
					stop();
				}
			});
			watcher.observe(canvas);
		} else {
			start();
		}

		return {
			setState: function (next) {
				state = next;
				if (!reduced) {
					return;
				}
				patternNames.forEach(function (name, index) {
					weights[index] = next === name ? 1 : 0;
				});
				var pose = POSE[next] || REST;
				headYaw = pose.yaw;
				headPitch = pose.pitch;
				headRoll = pose.roll;
				draw();
			},

			setHaloStyle: function (index) {
				gl.uniform1f(uHaloStyle, index);
				if (reduced) {
					draw();
				}
			},

			ripple: function (strength) {
				if (reduced) {
					return;
				}
				rippleAge = 0;
				rippleStrength = strength;
			},

			refresh: function () {
				draw();
			},

			pulse: function () {
				if (reduced) {
					return;
				}
				var tn = target.nor;
				for (var ii = 0; ii < count; ii++) {
					var kick = 0.5 + Math.random() * 1.1;
					for (var jj = ii * 3, end = jj + 3; jj < end; jj++) {
						vel[jj] += tn[jj] * kick;
					}
				}
			},

			setFrame: function (width, height, cx, cy, unit) {
				dpr = Math.min(window.devicePixelRatio || 1, 2);
				var w = Math.max(1, Math.round(width * dpr));
				var h = Math.max(1, Math.round(height * dpr));
				if (canvas.width !== w || canvas.height !== h) {
					canvas.width = w;
					canvas.height = h;
					gl.viewport(0, 0, w, h);
				}
				frame = { width: width, height: height, cx: cx, cy: cy, unit: unit };
				if (reduced) {
					draw();
				}
			},

			destroy: function () {
				stop();
				if (watcher) {
					watcher.disconnect();
				}
				if (gl && !gl.isContextLost()) {
					for (var bi = 0; bi < buffers.length; bi++) {
						gl.deleteBuffer(buffers[bi]);
					}
					if (program) {
						gl.deleteProgram(program);
					}
				}
			}
		};
	}

	/* ───────────────────────────── Mount ───────────────────────────── */

	var UNITS_PER_SLOT = 2.25;

	function mountAgent(root) {
		if (!root || root.getAttribute('data-nx-agent-ready') === 'true') {
			return null;
		}

		var canvas = root.querySelector('[data-nx-agent-canvas]');
		var slot = root.querySelector('[data-nx-agent-slot]');
		if (!canvas || !slot) {
			return null;
		}

		root.setAttribute('data-nx-agent-ready', 'true');

		var buttons = Array.prototype.slice.call(root.querySelectorAll('[data-nx-agent-state]'));
		var state = root.getAttribute('data-nx-agent-state') || 'idle';
		var followCursor = root.getAttribute('data-nx-agent-follow') !== 'false';
		var pointer = { current: { x: 0, y: 0, on: false } };
		var loudness = { current: 0 };
		var reduced = false;
		var engine = null;
		var rafVoice = 0;
		var destroyed = false;

		var motionQuery = window.matchMedia ? window.matchMedia(REDUCED_QUERY) : null;
		if (motionQuery) {
			reduced = motionQuery.matches;
		}

		function resting() {
			return followCursor && state === 'idle';
		}

		function syncButtons() {
			buttons.forEach(function (button) {
				var active = button.getAttribute('data-nx-agent-state') === state;
				button.setAttribute('aria-checked', active ? 'true' : 'false');
				button.tabIndex = active ? 0 : -1;
			});
		}

		function measure() {
			if (!engine) {
				return;
			}
			var c = canvas.getBoundingClientRect();
			var s = slot.getBoundingClientRect();
			if (!c.width || !c.height) {
				return;
			}
			engine.setFrame(
				c.width,
				c.height,
				s.left - c.left + s.width / 2,
				s.top - c.top + s.height / 2,
				s.height / UNITS_PER_SLOT
			);
		}

		function startVoice() {
			stopVoice();
			if (state !== 'voice') {
				loudness.current = 0;
				return;
			}
			var startTime = performance.now();
			function tick(now) {
				var t = (now - startTime) / 1000;
				var phrase = Math.pow(Math.max(0, Math.sin(t * 1.3)), 0.4);
				var syllable = 0.5 + 0.5 * Math.sin(t * 17 + Math.sin(t * 5.3) * 2);
				loudness.current = 0.12 + 0.55 * phrase * syllable;
				rafVoice = requestAnimationFrame(tick);
			}
			rafVoice = requestAnimationFrame(tick);
		}

		function stopVoice() {
			if (rafVoice) {
				cancelAnimationFrame(rafVoice);
				rafVoice = 0;
			}
		}

		function setState(next) {
			state = next;
			root.setAttribute('data-nx-agent-state', next);
			syncButtons();
			if (!resting()) {
				pointer.current = { x: pointer.current.x, y: pointer.current.y, on: false };
			}
			if (engine) {
				engine.setState(next);
			}
			if (reduced) {
				stopVoice();
				loudness.current = 0;
			} else {
				startVoice();
			}
		}

		var resizeObserver = null;
		function onResize() {
			measure();
		}

		function createEngine() {
			engine = createFigure(canvas, {
				reduced: reduced,
				pointer: pointer,
				level: loudness
			});
			if (!engine) {
				root.classList.add('is-fallback');
				return;
			}
			root.classList.remove('is-fallback');
			root.classList.add('is-ready');
			engine.setState(state);
			measure();
			if (reduced) {
				stopVoice();
				loudness.current = 0;
			} else {
				startVoice();
			}
		}

		function destroyEngine() {
			stopVoice();
			if (engine) {
				engine.destroy();
				engine = null;
			}
		}

		if ('ResizeObserver' in window) {
			resizeObserver = new ResizeObserver(onResize);
			resizeObserver.observe(canvas);
			resizeObserver.observe(slot);
		}
		window.addEventListener('resize', onResize, { passive: true });
		window.addEventListener('orientationchange', onResize, { passive: true });

		function onPointerMove(event) {
			if (event.pointerType === 'touch') {
				return;
			}
			pointer.current = {
				x: event.clientX,
				y: event.clientY,
				on: resting()
			};
		}
		function onPointerLeave() {
			pointer.current = { x: pointer.current.x, y: pointer.current.y, on: false };
		}
		root.addEventListener('pointermove', onPointerMove, { passive: true });
		root.addEventListener('pointerleave', onPointerLeave, { passive: true });

		function onButtonClick(event) {
			var next = event.currentTarget.getAttribute('data-nx-agent-state');
			if (next && next !== state) {
				setState(next);
			}
		}
		buttons.forEach(function (button) {
			button.addEventListener('click', onButtonClick);
		});

		function onButtonKeyDown(event) {
			var key = event.key;
			if (key !== 'ArrowRight' && key !== 'ArrowDown' && key !== 'ArrowLeft' && key !== 'ArrowUp') {
				return;
			}
			event.preventDefault();
			var index = buttons.indexOf(event.currentTarget);
			var direction = key === 'ArrowRight' || key === 'ArrowDown' ? 1 : -1;
			var next = buttons[(index + direction + buttons.length) % buttons.length];
			if (next) {
				next.focus();
				var nextState = next.getAttribute('data-nx-agent-state');
				if (nextState && nextState !== state) {
					setState(nextState);
				}
			}
		}
		buttons.forEach(function (button) {
			button.addEventListener('keydown', onButtonKeyDown);
		});

		function onMotionChange(event) {
			if (destroyed) {
				return;
			}
			reduced = event.matches;
			destroyEngine();
			createEngine();
		}
		if (motionQuery) {
			if (typeof motionQuery.addEventListener === 'function') {
				motionQuery.addEventListener('change', onMotionChange);
			} else if (typeof motionQuery.addListener === 'function') {
				motionQuery.addListener(onMotionChange);
			}
		}

		syncButtons();
		createEngine();

		return {
			setState: setState,
			destroy: function () {
				if (destroyed) {
					return;
				}
				destroyed = true;
				destroyEngine();
				if (resizeObserver) {
					resizeObserver.disconnect();
				}
				window.removeEventListener('resize', onResize);
				window.removeEventListener('orientationchange', onResize);
				root.removeEventListener('pointermove', onPointerMove);
				root.removeEventListener('pointerleave', onPointerLeave);
				buttons.forEach(function (button) {
					button.removeEventListener('click', onButtonClick);
					button.removeEventListener('keydown', onButtonKeyDown);
				});
				if (motionQuery) {
					if (typeof motionQuery.removeEventListener === 'function') {
						motionQuery.removeEventListener('change', onMotionChange);
					} else if (typeof motionQuery.removeListener === 'function') {
						motionQuery.removeListener(onMotionChange);
					}
				}
				root.classList.remove('is-ready', 'is-fallback');
				root.removeAttribute('data-nx-agent-ready');
			}
		};
	}

	function mountAll(scope) {
		var roots = (scope || document).querySelectorAll('[data-nx-agent]');
		var controllers = [];
		for (var i = 0; i < roots.length; i++) {
			var controller = mountAgent(roots[i]);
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

	window.NexoraParticleAgent = {
		mount: mountAgent,
		mountAll: mountAll
	};
})();
