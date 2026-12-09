export const SAMPLE_POINTS = 20;

export function dist(a, b) {
  return Math.hypot(a.x - b.x, a.y - b.y);
}

export function polylineLength(pts) {
  let len = 0;
  for (let i = 1; i < pts.length; i += 1) {
    len += dist(pts[i - 1], pts[i]);
  }
  return len;
}

export function resamplePolyline(pts, count = SAMPLE_POINTS) {
  if (!pts || pts.length === 0) return [];
  if (pts.length === 1) return Array.from({ length: count }, () => ({ ...pts[0] }));

  const totalLen = polylineLength(pts);
  if (totalLen < 0.001) {
    return Array.from({ length: count }, () => ({ ...pts[0] }));
  }

  const out = [{ ...pts[0] }];
  const step = totalLen / (count - 1);
  let targetDist = step;
  let accum = 0;

  for (let i = 1; i < pts.length && out.length < count; i += 1) {
    let segStart = pts[i - 1];
    const segEnd = pts[i];
    let segLen = dist(segStart, segEnd);

    while (accum + segLen >= targetDist && out.length < count) {
      const remain = targetDist - accum;
      const t = segLen > 0 ? remain / segLen : 0;
      const interp = {
        x: segStart.x + (segEnd.x - segStart.x) * t,
        y: segStart.y + (segEnd.y - segStart.y) * t,
      };
      out.push(interp);
      segStart = interp;
      segLen = dist(segStart, segEnd);
      accum = 0;
      targetDist = step;
    }
    accum += segLen;
  }

  while (out.length < count) {
    out.push({ ...pts[pts.length - 1] });
  }
  return out;
}

function centroid(pts) {
  let sx = 0;
  let sy = 0;
  for (let i = 0; i < pts.length; i += 1) {
    sx += pts[i].x;
    sy += pts[i].y;
  }
  return { x: sx / Math.max(1, pts.length), y: sy / Math.max(1, pts.length) };
}

function meanTangentCosine(aPts, bPts) {
  let sum = 0;
  let count = 0;
  const n = Math.min(aPts.length, bPts.length);
  for (let i = 0; i < n - 1; i += 1) {
    const ax = aPts[i + 1].x - aPts[i].x;
    const ay = aPts[i + 1].y - aPts[i].y;
    const bx = bPts[i + 1].x - bPts[i].x;
    const by = bPts[i + 1].y - bPts[i].y;
    const al = Math.hypot(ax, ay);
    const bl = Math.hypot(bx, by);
    if (al > 0.05 && bl > 0.05) {
      sum += (ax * bx + ay * by) / (al * bl);
      count += 1;
    }
  }
  return count > 0 ? sum / count : 0;
}

/**
 * Multi-metric stroke recognizer in 0..109 KanjiVG space.
 * Combines start/end proximity, average shape distance, max corner deviation,
 * tangent direction cosine similarity, and (in memory mode) bounded centroid shift tolerance.
 */
export function scoreStroke(
  rawUserPts,
  refPts,
  { refLen = 0, mode = 'trace', memoryOffset = null } = {}
) {
  const userLen = polylineLength(rawUserPts);
  const actualRefLen = refLen > 0 ? refLen : polylineLength(refPts);

  // Ignore accidental micro-taps without penalizing the user
  if (userLen < 2.5 && actualRefLen > 12) {
    return { ok: false, score: 0, reason: 'tap', offset: memoryOffset || { dx: 0, dy: 0 } };
  }

  const sampledUserRaw = resamplePolyline(rawUserPts, refPts.length);

  // In memory mode (no ghost guide), allow bounded handwriting translation (up to ±15 units)
  let dx = 0;
  let dy = 0;
  if (mode === 'memory') {
    if (memoryOffset) {
      dx = memoryOffset.dx;
      dy = memoryOffset.dy;
    } else {
      const uc = centroid(sampledUserRaw);
      const rc = centroid(refPts);
      dx = Math.max(-15, Math.min(15, rc.x - uc.x));
      dy = Math.max(-15, Math.min(15, rc.y - uc.y));
    }
  }

  const sampledUser =
    dx !== 0 || dy !== 0
      ? sampledUserRaw.map((p) => ({ x: p.x + dx, y: p.y + dy }))
      : sampledUserRaw;

  const reversedUser = [...sampledUser].reverse();

  const startDist = dist(sampledUser[0], refPts[0]);
  const endDist = dist(sampledUser[sampledUser.length - 1], refPts[refPts.length - 1]);

  let sumDist = 0;
  let maxDist = 0;
  let sumRevDist = 0;
  for (let i = 0; i < refPts.length; i += 1) {
    const d = dist(sampledUser[i], refPts[i]);
    sumDist += d;
    if (d > maxDist) maxDist = d;
    sumRevDist += dist(reversedUser[i], refPts[i]);
  }
  const avgDist = sumDist / refPts.length;
  const revAvgDist = sumRevDist / refPts.length;

  const dirScore = meanTangentCosine(sampledUser, refPts);
  const revDirScore = meanTangentCosine(reversedUser, refPts);

  // Overall start->end vector cosine (guards against 180-degree flips on short strokes too)
  const uVecX = sampledUser[sampledUser.length - 1].x - sampledUser[0].x;
  const uVecY = sampledUser[sampledUser.length - 1].y - sampledUser[0].y;
  const rVecX = refPts[refPts.length - 1].x - refPts[0].x;
  const rVecY = refPts[refPts.length - 1].y - refPts[0].y;
  const uVecL = Math.hypot(uVecX, uVecY);
  const rVecL = Math.hypot(rVecX, rVecY);
  const overallCos = uVecL > 1 && rVecL > 1 ? (uVecX * rVecX + uVecY * rVecY) / (uVecL * rVecL) : dirScore;

  // Detect backwards / reversed stroke explicitly
  if (
    (revDirScore > dirScore + 0.3 && revDirScore > 0.42 && revAvgDist <= 26) ||
    (overallCos < -0.35 && revAvgDist < avgDist * 0.85 && revAvgDist <= 26)
  ) {
    return { ok: false, score: 0, reason: 'reversed', offset: { dx, dy } };
  }

  const isShortDot = actualRefLen < 18;
  const isMemory = mode === 'memory';
  const lenRatio = userLen / Math.max(4, actualRefLen);

  // Calibrated tolerances (slightly more forgiving on position in memory mode, strict on shape/direction)
  const maxStart = isShortDot ? (isMemory ? 25 : 22) : (isMemory ? 26 : 22);
  const maxEnd = isShortDot ? (isMemory ? 26 : 23) : (isMemory ? 28 : 24);
  const maxAvg = isShortDot ? (isMemory ? 23 : 20) : (isMemory ? 24 : 20);
  const maxCornerDev = isShortDot ? 30 : (isMemory ? 36 : 31);
  const minDir = isShortDot ? 0.15 : 0.42;

  if (!isShortDot && (lenRatio < 0.44 || lenRatio > 2.15)) {
    return { ok: false, score: 0, reason: 'length', offset: { dx, dy } };
  }

  if (dirScore < minDir) {
    return { ok: false, score: 0, reason: 'direction', offset: { dx, dy } };
  }

  if (maxDist > maxCornerDev && avgDist <= maxAvg * 1.15) {
    return { ok: false, score: 0, reason: 'corner', offset: { dx, dy } };
  }

  const ok = startDist <= maxStart && endDist <= maxEnd && avgDist <= maxAvg && maxDist <= maxCornerDev;

  if (!ok) {
    return { ok: false, score: 0, reason: 'position', offset: { dx, dy } };
  }

  // Compute transparent 0..100% accuracy score
  const posAccuracy = Math.max(0, 1 - avgDist / (maxAvg * 1.15));
  const dirAccuracy = Math.max(0, (dirScore + 1) / 2);
  const endAccuracy = Math.max(0, 1 - (startDist + endDist) / ((maxStart + maxEnd) * 1.2));
  const rawScore = (posAccuracy * 0.52 + dirAccuracy * 0.28 + endAccuracy * 0.2) * 100;
  const score = Math.max(60, Math.min(100, Math.round(rawScore)));

  return { ok: true, score, reason: 'ok', offset: { dx, dy } };
}

/**
 * Computes final Kanji writing accuracy and Japanese Hanko grade stamp (優 / 良 / 可).
 */
export function computeKanjiGrade(strokeScores, mistakes = 0, hintsUsed = 0) {
  const avg =
    strokeScores.length > 0
      ? strokeScores.reduce((acc, v) => acc + v, 0) / strokeScores.length
      : 85;
  const penalty = mistakes * 5 + hintsUsed * 7;
  const accuracy = Math.max(45, Math.min(100, Math.round(avg - penalty)));

  if (accuracy >= 88 && mistakes <= 1 && hintsUsed === 0) {
    return { accuracy, stamp: '優', label: 'Sempurna', tone: 'success' };
  }
  if (accuracy >= 72) {
    return { accuracy, stamp: '良', label: 'Bagus', tone: 'primary' };
  }
  return { accuracy, stamp: '可', label: 'Cukup', tone: 'warning' };
}
