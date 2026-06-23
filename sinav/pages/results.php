<?php
declare(strict_types=1);

$questionsData = json_decode(file_get_contents(__DIR__ . '/../data/questions.json'), true);
$topics        = $questionsData['topics'];
$topicMap      = array_column($topics, null, 'id');

$result = $_SESSION['exam_result'] ?? $_SESSION['quiz_result'] ?? null;

if (!$result) {
    echo '<div class="alert alert-warning">⚠️ Sonuç bulunamadı. Lütfen önce bir sınav veya quiz yapın.</div>';
    echo '<div style="text-align:center;margin-top:2rem">
            <a href="index.php?page=exam" class="btn btn-primary btn-lg" style="margin-right:1rem">📝 Deneme Sınavı</a>
            <a href="index.php?page=quiz" class="btn btn-secondary btn-lg">⚡ Mini Quiz</a>
          </div>';
    return;
}

$isExam    = $result['type'] === 'exam';
$questions = $result['questions'];
$answers   = $result['answers'];   // [q_index => chosen_option]
$correct   = $result['correct'];
$total     = $result['total'];
$duration  = $result['duration'] ?? 0;
$byTopic   = $result['byTopic']  ?? [];
$letters   = ['A','B','C','D'];

/* ── Recalculate counters safely ── */
$wrongCount = 0;
$emptyCount = 0;
foreach ($questions as $i => $q) {
    if (!isset($answers[$i])) {
        $emptyCount++;
    } elseif ((int)$answers[$i] !== (int)$q['answer']) {
        $wrongCount++;
    }
}

/* ── Score (always out of 100) ── */
$score  = $total > 0 ? round($correct / $total * 100) : 0;
$passed = $score >= 70;

/* ── Duration ── */
$durStr = intdiv($duration, 60) . ' dk ' . ($duration % 60) . ' sn';

/* ── Grade ── */
function gradeInfo(int|float $s): array {
    $s = (int)$s;
    if ($s >= 90) return ['label'=>'PEKİYİ',    'color'=>'#27ae60','emoji'=>'🏆'];
    if ($s >= 80) return ['label'=>'İYİ',        'color'=>'#2ecc71','emoji'=>'🥇'];
    if ($s >= 70) return ['label'=>'ORTA',       'color'=>'#f39c12','emoji'=>'✅'];
    if ($s >= 60) return ['label'=>'GEÇERSİZ',  'color'=>'#e67e22','emoji'=>'⚠️'];
    return             ['label'=>'BAŞARISIZ',    'color'=>'#e74c3c','emoji'=>'❌'];
}
$gi = gradeInfo($score);
?>

<h2 class="section-title">📊 <?= $isExam ? 'Deneme Sınavı' : 'Mini Quiz' ?> Sonuçları</h2>

<!-- Hero -->
<div class="result-hero">
  <div class="score-circle <?= $passed ? 'pass' : 'fail' ?>">
    <div class="score-number"><?= $score ?></div>
    <div class="score-label">/ 100</div>
  </div>

  <h2 style="font-size:1.8rem;margin-bottom:0.4rem"><?= $gi['emoji'] ?> <?= $gi['label'] ?></h2>
  <p style="color:<?= $gi['color'] ?>;font-weight:700;font-size:1.05rem;margin-bottom:1.5rem">
    <?= $passed ? '✅ Tebrikler! Geçme notunu aldınız.' : '❌ Geçemediniz. Eksik konularınıza odaklanın.' ?>
  </p>

  <div style="display:flex;gap:2.5rem;justify-content:center;flex-wrap:wrap;margin-bottom:1.5rem">
    <div style="text-align:center">
      <div style="font-size:2rem;font-weight:800;color:var(--success)"><?= $correct ?></div>
      <div style="font-size:0.8rem;color:var(--text-muted)">Doğru</div>
    </div>
    <div style="text-align:center">
      <div style="font-size:2rem;font-weight:800;color:var(--danger)"><?= $wrongCount ?></div>
      <div style="font-size:0.8rem;color:var(--text-muted)">Yanlış</div>
    </div>
    <div style="text-align:center">
      <div style="font-size:2rem;font-weight:800;color:var(--text-muted)"><?= $emptyCount ?></div>
      <div style="font-size:0.8rem;color:var(--text-muted)">Boş</div>
    </div>
    <div style="text-align:center">
      <div style="font-size:2rem;font-weight:800;color:var(--info)"><?= $durStr ?></div>
      <div style="font-size:0.8rem;color:var(--text-muted)">Süre</div>
    </div>
  </div>

  <!-- Real exam scoring note -->
  <div style="padding:1rem 1.5rem;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);border-radius:8px;display:inline-block;text-align:left">
    <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.3rem">📋 Gerçek Sınav Değerlendirmesi (100 puan üzerinden)</div>
    <div style="font-size:1rem;font-weight:700">
      <?= $correct ?> doğru × 1 puan = <span style="color:var(--accent)"><?= $correct ?> puan</span>
      &nbsp;·&nbsp; Geçme Notu: <span style="color:<?= $passed?'var(--success)':'var(--danger)' ?>">70/100</span>
      &nbsp;·&nbsp; Sonuç: <span style="color:<?= $gi['color'] ?>"><?= $gi['label'] ?></span>
    </div>
    <?php if (!$passed): ?>
    <div style="font-size:0.8rem;color:var(--danger);margin-top:0.4rem">
      Geçmek için <?= 70 - $correct ?> daha doğru cevap gerekiyor.
    </div>
    <?php endif; ?>
  </div>
</div>

<?php if ($isExam && !empty($byTopic)): ?>
<!-- Topic breakdown -->
<h2 class="section-title">📚 Konu Bazlı Analiz</h2>
<div class="grid grid-2" style="margin-bottom:2rem">
  <?php foreach ($byTopic as $tid => $stat):
    $td    = $topicMap[$tid] ?? null;
    $tpct  = $stat['total'] > 0 ? round($stat['correct']/$stat['total']*100) : 0;
    $tpass = $tpct >= 60;
  ?>
  <div class="card" style="border-left:3px solid <?= $tpass?'var(--success)':'var(--danger)' ?>">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem">
      <span style="font-weight:700;font-size:0.95rem">
        <?= $td['icon'] ?? '' ?> <?= htmlspecialchars($td['name'] ?? $tid) ?>
      </span>
      <span style="font-size:1rem;font-weight:800;color:<?= $tpass?'var(--success)':'var(--danger)' ?>">
        %<?= $tpct ?>
      </span>
    </div>
    <div class="progress-bar" style="height:8px;margin-bottom:0.5rem">
      <div class="progress-fill" style="width:<?= $tpct ?>%;background:<?= $tpass?'var(--success)':'var(--danger)' ?>"></div>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:0.8rem;color:var(--text-muted)">
      <span>✅ <?= $stat['correct'] ?> doğru / <?= $stat['total'] ?> soru</span>
      <?php if (!$tpass): ?>
      <a href="index.php?page=quiz&topic=<?= htmlspecialchars($tid) ?>" style="color:var(--accent);text-decoration:none;font-weight:600">⚡ Quiz yap →</a>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Recommendations -->
<?php
$weakTopics = array_filter($byTopic, fn($s) => $s['total']>0 && $s['correct']/$s['total'] < 0.6);
if (!empty($weakTopics)):
?>
<div class="alert alert-warning" style="margin-bottom:2rem">
  ⚠️ <strong>Zayıf Konularınız:</strong>
  <?php foreach ($weakTopics as $tid => $s):
    $td = $topicMap[$tid] ?? null;
  ?>
    <a href="index.php?page=quiz&topic=<?= htmlspecialchars($tid) ?>" style="color:var(--accent);margin-left:0.5rem">
      <?= $td['icon'] ?? '' ?> <?= htmlspecialchars($td['name'] ?? $tid) ?>
    </a>
  <?php endforeach; ?>
  &nbsp;— Bu konulardan mini quiz çözerek eksiklerini gider!
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Question review -->
<h2 class="section-title">🔍 Soru Analizi</h2>

<div style="display:flex;gap:0.75rem;margin-bottom:1.25rem;flex-wrap:wrap">
  <button class="btn btn-secondary" id="btnAll"     onclick="filterQ('all')"     style="border-color:var(--border)">Tümü (<?= $total ?>)</button>
  <button class="btn btn-secondary" id="btnWrong"   onclick="filterQ('wrong')"   style="border-color:var(--danger);color:var(--danger)">❌ Yanlış+Boş (<?= $wrongCount + $emptyCount ?>)</button>
  <button class="btn btn-secondary" id="btnCorrect" onclick="filterQ('correct')" style="border-color:var(--success);color:var(--success)">✅ Doğru (<?= $correct ?>)</button>
</div>

<div id="questionReview">
<?php foreach ($questions as $idx => $q):
  $ua        = isset($answers[$idx]) ? (int)$answers[$idx] : null;
  $isCorrect = $ua !== null && $ua === (int)$q['answer'];
  $isWrong   = $ua !== null && !$isCorrect;
  $isEmpty   = $ua === null;
  $borderClr = $isCorrect ? 'var(--success)' : ($isEmpty ? 'var(--border)' : 'var(--danger)');
?>
<div class="question-card review-item <?= $isCorrect ? 'q-correct' : 'q-wrong' ?>"
     id="review-<?= $idx ?>"
     style="margin-bottom:1rem;border-left:4px solid <?= $borderClr ?>">

  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;flex-wrap:wrap;gap:0.5rem">
    <div class="question-number" style="margin:0">
      Soru <?= $idx + 1 ?>
      &nbsp;·&nbsp;
      <?= htmlspecialchars($topicMap[$q['topic']]['icon'] ?? '') ?>
      <?= htmlspecialchars($topicMap[$q['topic']]['name'] ?? $q['topic']) ?>
    </div>
    <span class="stat-badge <?= $isCorrect ? 'badge-green' : ($isEmpty ? 'badge-blue' : 'badge-red') ?>">
      <?= $isCorrect ? '✅ Doğru' : ($isEmpty ? '⬜ Boş' : '❌ Yanlış') ?>
    </span>
  </div>

  <div class="question-text" style="font-size:0.98rem;margin-bottom:0.75rem">
    <?= htmlspecialchars($q['question']) ?>
  </div>

  <div style="font-size:0.88rem;display:flex;flex-direction:column;gap:0.3rem">
    <?php if (!$isEmpty): ?>
    <div style="color:<?= $isCorrect?'var(--success)':'var(--danger)' ?>">
      Senin cevabın: <strong><?= $letters[$ua] ?>. <?= htmlspecialchars($q['options'][$ua]) ?></strong>
    </div>
    <?php endif; ?>
    <?php if (!$isCorrect): ?>
    <div style="color:var(--success)">
      Doğru cevap: <strong><?= $letters[$q['answer']] ?>. <?= htmlspecialchars($q['options'][$q['answer']]) ?></strong>
    </div>
    <?php endif; ?>
  </div>

  <div class="explanation-box show" style="margin-top:0.75rem">
    💡 <?= htmlspecialchars($q['explanation']) ?>
  </div>
</div>
<?php endforeach; ?>
</div>

<div style="display:flex;gap:1rem;justify-content:center;margin-top:2.5rem;flex-wrap:wrap">
  <?php if ($isExam): ?>
    <a href="index.php?page=exam" class="btn btn-primary btn-lg">🔄 Yeni Deneme Sınavı</a>
  <?php else: ?>
    <a href="index.php?page=quiz" class="btn btn-primary btn-lg">⚡ Yeni Mini Quiz</a>
  <?php endif; ?>
  <a href="index.php?page=schedule" class="btn btn-secondary btn-lg">📅 Çalışma Takvimi</a>
  <a href="index.php" class="btn btn-secondary btn-lg">🏠 Ana Sayfa</a>
</div>

<script>
function filterQ(type) {
  document.querySelectorAll('#btnAll,#btnWrong,#btnCorrect').forEach(b => b.style.fontWeight='');
  document.getElementById('btn' + type.charAt(0).toUpperCase() + type.slice(1)).style.fontWeight = '800';

  document.querySelectorAll('.review-item').forEach(el => {
    const isRight = el.classList.contains('q-correct');
    if (type === 'all')     el.style.display = 'block';
    else if (type==='correct') el.style.display = isRight ? 'block' : 'none';
    else el.style.display = !isRight ? 'block' : 'none';
  });
}
</script>
