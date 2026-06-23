<?php
declare(strict_types=1);

$questionsData = json_decode(file_get_contents(__DIR__ . '/../data/questions.json'), true);
$allQuestions  = $questionsData['questions'];
$topics        = $questionsData['topics'];
$topicMap      = array_column($topics, null, 'id');

$activeExam = $_SESSION['exam'] ?? null;

$letters = ['A','B','C','D'];
?>

<?php if (!$activeExam): ?>

<h2 class="section-title">📝 Deneme Sınavı</h2>

<!-- Stats grid -->
<div class="grid grid-4" style="margin-bottom:1.5rem">
  <div class="card" style="text-align:center;border-color:var(--accent)">
    <div style="font-size:2.8rem;font-weight:900;color:var(--accent)">100</div>
    <div style="color:var(--text-muted);font-size:0.85rem;margin-top:0.25rem">Toplam Soru</div>
  </div>
  <div class="card" style="text-align:center">
    <div style="font-size:2.8rem;font-weight:900;color:var(--info)">90</div>
    <div style="color:var(--text-muted);font-size:0.85rem;margin-top:0.25rem">Dakika Süre</div>
  </div>
  <div class="card" style="text-align:center;border-color:var(--success)">
    <div style="font-size:2.8rem;font-weight:900;color:var(--success)">70</div>
    <div style="color:var(--text-muted);font-size:0.85rem;margin-top:0.25rem">Geçme Notu</div>
  </div>
  <div class="card" style="text-align:center">
    <div style="font-size:2.8rem;font-weight:900;color:var(--warning)">0</div>
    <div style="color:var(--text-muted);font-size:0.85rem;margin-top:0.25rem">Yanış Silme (Yok)</div>
  </div>
</div>

<div class="alert alert-warning">
  ⚠️ <strong>Önemli:</strong> Sınav başladıktan sonra geri sayım durmuyor. Süre dolunca cevaplar otomatik kaydedilir. Sayfayı yenilersen sınav kaldığı yerden devam eder.
</div>

<div class="alert alert-info">
  ℹ️ Gerçek Özel Güvenlik Sınavı: <strong>100 soru, 90 dakika</strong>. Her doğru cevap 1 puan. <strong>70 ve üzeri = geçti.</strong> Yanlış cevap puanı düşürmez.
</div>

<?php if (isset($_SESSION['exam_result'])): ?>
<div class="alert alert-success">
  📊 Son deneme sınavın: <strong><?= $_SESSION['exam_result']['correct'] ?>/<?= $_SESSION['exam_result']['total'] ?></strong> doğru (%<?= round($_SESSION['exam_result']['correct']/$_SESSION['exam_result']['total']*100) ?> puan).
  <a href="index.php?page=results" style="color:var(--accent);text-decoration:none;font-weight:700"> Sonuçları tekrar gör →</a>
</div>
<?php endif; ?>

<div class="card" style="text-align:center;max-width:520px;margin:0 auto;padding:2.5rem">
  <div style="font-size:4.5rem;margin-bottom:1rem">🎯</div>
  <h3 style="font-size:1.5rem;margin-bottom:0.75rem">Deneme Sınavına Hazır mısın?</h3>
  <p style="color:var(--text-muted);margin-bottom:2rem;line-height:1.7">
    Tüm konulardan karıştırılmış <strong>100 soru</strong>, tam <strong>90 dakika</strong> süre.<br>
    Gerçek sınav koşullarında kendini test et!
  </p>

  <form method="POST">
    <input type="hidden" name="action" value="start_exam">
    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;font-size:1.1rem">
      🚀 Sınavı Başlat
    </button>
  </form>

  <div style="margin-top:1.25rem;display:flex;gap:0.75rem;justify-content:center">
    <a href="index.php?page=quiz" class="btn btn-secondary">⚡ Mini Quiz</a>
    <a href="index.php?page=schedule" class="btn btn-secondary">📅 Takvim</a>
  </div>
</div>

<?php else: /* ── Active exam ── */ ?>

<?php
$exam      = $activeExam;
$questions = $exam['questions'];
$answers   = $exam['answers'];
$totalQ    = count($questions);
$elapsed   = time() - $exam['started_at'];
$remaining = max(0, $exam['duration'] - $elapsed);
?>

<!-- Sticky header -->
<div id="examHeader" style="position:sticky;top:64px;z-index:90;background:var(--bg-card);
     border:1px solid var(--border);border-radius:var(--radius);
     padding:0.85rem 1.25rem;margin-bottom:1.25rem;
     display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;
     box-shadow:0 4px 20px rgba(0,0,0,0.4)">

  <div>
    <div style="font-weight:800;font-size:1.05rem">📝 Deneme Sınavı</div>
    <div style="font-size:0.82rem;color:var(--text-muted)">
      <span id="answeredCount"><?= count($answers) ?></span>/<?= $totalQ ?> cevaplandı
    </div>
  </div>

  <div style="text-align:center">
    <div style="font-size:0.7rem;color:var(--text-muted);margin-bottom:0.2rem;text-transform:uppercase;letter-spacing:0.08em">Kalan Süre</div>
    <div class="timer-display" id="timer">--:--</div>
  </div>

  <div style="display:flex;gap:0.6rem">
    <form method="POST" style="display:inline">
      <input type="hidden" name="action" value="discard_exam">
      <button type="submit" class="btn btn-secondary" style="font-size:0.82rem;padding:0.5rem 0.9rem"
              onclick="return confirm('Sınavı iptal etmek istediğine emin misin? Tüm cevapların silinir.')">✕ İptal</button>
    </form>
    <form method="POST" id="finishExamForm">
      <input type="hidden" name="action" value="finish_exam">
      <button type="button" class="btn btn-primary" onclick="confirmFinish()">Sınavı Bitir →</button>
    </form>
  </div>
</div>

<!-- Answer nav -->
<div style="margin-bottom:1.25rem">
  <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.5rem">
    Soru navigasyonu — <span style="color:var(--accent)">■</span> cevaplandı &nbsp; <span style="color:var(--text-muted)">□</span> boş
  </div>
  <div class="answer-nav" id="answerNav">
    <?php for ($i = 0; $i < $totalQ; $i++): ?>
    <button class="answer-nav-btn <?= isset($answers[$i]) ? 'answered' : '' ?>"
            id="nav-<?= $i ?>"
            onclick="scrollToQ(<?= $i ?>)"
            title="Soru <?= $i+1 ?>"><?= $i+1 ?></button>
    <?php endfor; ?>
  </div>
</div>

<!-- Question cards -->
<?php foreach ($questions as $idx => $q):
  $ua = isset($answers[$idx]) ? (int)$answers[$idx] : null;
?>
<div class="question-card" id="qcard-<?= $idx ?>" style="margin-bottom:1rem">
  <div class="question-number">
    Soru <?= $idx+1 ?> / <?= $totalQ ?>
    &nbsp;·&nbsp;
    <?= htmlspecialchars($topicMap[$q['topic']]['icon'] ?? '') ?>
    <?= htmlspecialchars($topicMap[$q['topic']]['name'] ?? '') ?>
    <span style="float:right;font-size:0.72rem;padding:0.15rem 0.5rem;border-radius:4px;
          background:<?= $q['difficulty']==='kolay'?'rgba(39,174,96,0.2)':($q['difficulty']==='orta'?'rgba(243,156,18,0.2)':'rgba(231,76,60,0.2)') ?>;
          color:<?= $q['difficulty']==='kolay'?'var(--success)':($q['difficulty']==='orta'?'var(--warning)':'var(--danger)') ?>">
      <?= ucfirst($q['difficulty']) ?>
    </span>
  </div>

  <div class="question-text"><?= htmlspecialchars($q['question']) ?></div>

  <div class="options-list">
    <?php foreach ($q['options'] as $oi => $opt): ?>
    <button class="option-btn <?= $ua === $oi ? 'selected' : '' ?>"
            onclick="selectAnswer(<?= $idx ?>, <?= $oi ?>, this)"
            id="opt-<?= $idx ?>-<?= $oi ?>">
      <span class="option-letter" id="ltr-<?= $idx ?>-<?= $oi ?>"><?= $letters[$oi] ?></span>
      <?= htmlspecialchars($opt) ?>
    </button>
    <?php endforeach; ?>
  </div>
</div>
<?php endforeach; ?>

<div style="text-align:center;padding:2rem">
  <button class="btn btn-primary btn-lg" onclick="confirmFinish()">✅ Sınavı Tamamla ve Sonuçları Gör</button>
</div>

<!-- Confirm Modal -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal">
    <div style="font-size:3.5rem;margin-bottom:1rem">🤔</div>
    <h3 style="margin-bottom:0.75rem">Sınavı Bitir</h3>
    <p id="modalMsg" style="color:var(--text-muted);margin-bottom:1.5rem">Emin misin?</p>
    <div class="modal-actions">
      <button class="btn btn-secondary" onclick="document.getElementById('confirmModal').classList.remove('show')">Geri Dön</button>
      <button class="btn btn-primary" onclick="document.getElementById('finishExamForm').submit()">Evet, Bitir</button>
    </div>
  </div>
</div>

<script>
const REMAINING_INIT = <?= $remaining ?>;
const TOTAL_Q        = <?= $totalQ ?>;
let remaining  = REMAINING_INIT;
let answeredSet = new Set(<?= json_encode(array_map('intval', array_keys($answers))) ?>);

/* ── Timer ── */
function pad(n){ return String(n).padStart(2,'0'); }

function tick() {
  if (remaining <= 0) {
    document.getElementById('timer').textContent = '00:00';
    document.getElementById('timer').classList.add('urgent');
    document.getElementById('finishExamForm').submit();
    return;
  }
  const m = Math.floor(remaining/60), s = remaining%60;
  document.getElementById('timer').textContent = `${pad(m)}:${pad(s)}`;
  if (remaining <= 300) document.getElementById('timer').classList.add('urgent');
  remaining--;
}
tick();
setInterval(tick, 1000);

/* ── Answer selection ── */
function selectAnswer(qIdx, optIdx, btn) {
  const alreadySelected = btn.classList.contains('selected');

  // Clear row
  for (let i = 0; i < 4; i++) {
    const b = document.getElementById(`opt-${qIdx}-${i}`);
    const l = document.getElementById(`ltr-${qIdx}-${i}`);
    if (!b) continue;
    b.classList.remove('selected');
    if (l) { l.style.background=''; l.style.color=''; }
  }

  if (!alreadySelected) {
    btn.classList.add('selected');
    const ltr = document.getElementById(`ltr-${qIdx}-${optIdx}`);
    if (ltr) { ltr.style.background='var(--info)'; ltr.style.color='white'; }
    answeredSet.add(qIdx);
  } else {
    answeredSet.delete(qIdx);
  }

  // Nav button
  const navBtn = document.getElementById(`nav-${qIdx}`);
  if (navBtn) navBtn.classList.toggle('answered', answeredSet.has(qIdx));

  // Count
  document.getElementById('answeredCount').textContent = answeredSet.size;

  // Save
  fetch('index.php?page=exam', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: `action=save_answer&q_index=${qIdx}&answer=${alreadySelected ? -1 : optIdx}`
  });
}

function scrollToQ(idx) {
  const el = document.getElementById(`qcard-${idx}`);
  if (el) el.scrollIntoView({ behavior:'smooth', block:'center' });
}

function confirmFinish() {
  const unanswered = TOTAL_Q - answeredSet.size;
  document.getElementById('modalMsg').textContent = unanswered > 0
    ? `${unanswered} soruyu cevaplamadın. Boş sorular 0 puan alır. Yine de bitirmek istiyor musun?`
    : 'Tüm sorular cevaplandı! Sınavı bitirmek istiyor musun?';
  document.getElementById('confirmModal').classList.add('show');
}

/* Restore previously selected answers visually */
<?php foreach ($answers as $qi => $ai): ?>
(function(){
  const btn = document.getElementById(`opt-<?= $qi ?>-<?= $ai ?>`);
  const ltr = document.getElementById(`ltr-<?= $qi ?>-<?= $ai ?>`);
  if (btn) { btn.classList.add('selected'); }
  if (ltr) { ltr.style.background='var(--info)'; ltr.style.color='white'; }
})();
<?php endforeach; ?>
</script>

<?php endif; ?>
