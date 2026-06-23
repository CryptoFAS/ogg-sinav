<?php
declare(strict_types=1);

$questionsData = json_decode(file_get_contents(__DIR__ . '/../data/questions.json'), true);
$allQuestions  = $questionsData['questions'];
$topics        = $questionsData['topics'];
$topicMap      = array_column($topics, null, 'id');

$selectedTopic = $_GET['topic'] ?? null;
$activeQuiz    = $_SESSION['quiz'] ?? null;
$letters    = ['A','B','C','D'];
?>

<?php if (!$activeQuiz): ?>

<h2 class="section-title">⚡ Mini Quiz</h2>

<div class="alert alert-info">
  📌 Her mini quiz <strong>10 soru</strong>dan oluşur. Cevabını seçince anında <span style="color:var(--success)">doğru</span>/<span style="color:var(--danger)">yanlış</span> görecek, açıklama okuyabileceksin. Süre sınırı yok — anlamaya odaklan!
</div>

<div class="grid grid-2">
  <!-- Konu seçimi -->
  <div>
    <form method="POST">
      <input type="hidden" name="action" value="start_quiz">
      <div style="display:flex;flex-direction:column;gap:0.6rem;margin-bottom:1.5rem">

        <?php
        $radioStyle = 'display:flex;align-items:center;gap:0.85rem;padding:0.9rem 1.1rem;background:var(--bg-card2);border:2px solid var(--border);border-radius:10px;cursor:pointer;transition:all 0.2s';
        ?>

        <label style="<?= $radioStyle ?>" onclick="this.style.borderColor='var(--accent)'">
          <input type="radio" name="topic" value="all" checked style="accent-color:var(--accent)">
          <span style="font-size:1.2rem">🎯</span>
          <div>
            <div style="font-weight:700;font-size:0.95rem">Karışık — Tüm Konular</div>
            <div style="font-size:0.78rem;color:var(--text-muted)"><?= count($allQuestions) ?> sorudan rastgele 10 adet</div>
          </div>
        </label>

        <?php foreach ($topics as $topic):
          $cnt = count(array_filter($allQuestions, fn($q) => $q['topic'] === $topic['id']));
        ?>
        <label style="<?= $radioStyle ?>" onclick="this.style.borderColor='<?= $topic['color'] ?>'">
          <input type="radio" name="topic" value="<?= $topic['id'] ?>" <?= $selectedTopic === $topic['id'] ? 'checked' : '' ?> style="accent-color:var(--accent)">
          <span style="font-size:1.2rem"><?= $topic['icon'] ?></span>
          <div style="flex:1">
            <div style="font-weight:700;font-size:0.95rem"><?= htmlspecialchars($topic['name']) ?></div>
            <div style="font-size:0.78rem;color:var(--text-muted)"><?= $cnt ?> soru mevcut</div>
          </div>
          <span style="font-size:0.75rem;background:<?= $topic['color'] ?>33;color:<?= $topic['color'] ?>;padding:0.2rem 0.5rem;border-radius:4px;font-weight:700">%<?= $topic['weight'] ?></span>
        </label>
        <?php endforeach; ?>
      </div>
      <button type="submit" class="btn btn-primary btn-lg" style="width:100%">⚡ Quizi Başlat</button>
    </form>
  </div>

  <!-- Bilgi -->
  <div style="display:flex;flex-direction:column;gap:1rem">
    <div class="card">
      <h3 style="margin-bottom:0.75rem;font-size:1rem">📋 Mini Quiz Nasıl Çalışır?</h3>
      <ul style="list-style:none;display:flex;flex-direction:column;gap:0.55rem">
        <?php foreach ([
          '10 soru — hızlı ve etkili',
          'Cevap seçince anlık geri bildirim',
          'Her sorunun açıklaması gösterilir',
          'Süre sınırı yok — anlamaya odaklan',
          'Sorular her seferinde karıştırılır',
          'Bitince konu bazlı analiz gösterilir',
        ] as $tip): ?>
        <li style="color:var(--text-muted);font-size:0.88rem">✅ <?= $tip ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="card" style="background:rgba(201,168,76,0.06);border-color:rgba(201,168,76,0.3)">
      <h3 style="margin-bottom:0.5rem;font-size:0.95rem;color:var(--accent)">💡 Çalışma Stratejisi</h3>
      <p style="color:var(--text-muted);font-size:0.85rem;line-height:1.7">
        Önce <strong>Hukuki Bilgiler</strong> quizini çöz (sınavın %30'u). Ardından
        <strong>Koruma & Güvenlik</strong> (%20). Her konuda %80 üstü alana kadar tekrar et.
        En son <em>Karışık</em> quizle kendini test et.
      </p>
    </div>
  </div>
</div>

<?php else: /* ── Active quiz ── */ ?>

<?php
$quiz      = $activeQuiz;
$questions = $quiz['questions'];
$answers   = $quiz['answers'];
$totalQ    = count($questions);
$answeredN = count($answers);
$topicObj  = $topicMap[$quiz['topic']] ?? null;
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
  <div>
    <h2 style="font-size:1.2rem;font-weight:800">
      ⚡ <?= $topicObj ? htmlspecialchars($topicObj['icon'].' '.$topicObj['name']) : 'Karışık Quiz' ?>
    </h2>
    <div style="font-size:0.85rem;color:var(--text-muted)" id="progressText">
      <?= $answeredN ?>/<?= $totalQ ?> cevaplandı
    </div>
  </div>
  <div style="display:flex;gap:0.75rem;align-items:center">
    <div style="text-align:right">
      <div class="progress-bar" style="width:160px">
        <div class="progress-fill" id="progressBar"
             style="width:<?= $totalQ>0?round($answeredN/$totalQ*100):0 ?>%"></div>
      </div>
    </div>
    <form method="POST" style="display:inline">
      <input type="hidden" name="action" value="discard_quiz">
      <button type="submit" class="btn btn-secondary" style="font-size:0.82rem;padding:0.5rem 0.9rem"
              onclick="return confirm('Quizi iptal etmek istiyor musun?')">✕ İptal</button>
    </form>
    <form method="POST" id="finishForm">
      <input type="hidden" name="action" value="finish_quiz">
      <button type="button" class="btn btn-primary" onclick="finishQuiz()" id="finishBtn">
        Bitir & Sonuçlar →
      </button>
    </form>
  </div>
</div>

<!-- Questions -->
<?php foreach ($questions as $idx => $q):
  $ua         = isset($answers[$idx]) ? (int)$answers[$idx] : null;
  $isAnswered = $ua !== null;
?>
<div class="question-card" id="qcard-<?= $idx ?>" style="margin-bottom:1.25rem">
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
    <?php foreach ($q['options'] as $oi => $opt):
      $cls = '';
      if ($isAnswered) {
          if ($oi === (int)$q['answer']) $cls = 'correct';
          elseif ($oi === $ua)           $cls = 'wrong';
      }
    ?>
    <button class="option-btn <?= $cls ?>"
            onclick="answerQ(<?= $idx ?>, <?= $oi ?>, <?= (int)$q['answer'] ?>)"
            id="opt-<?= $idx ?>-<?= $oi ?>"
            <?= $isAnswered ? 'disabled' : '' ?>>
      <span class="option-letter" id="ltr-<?= $idx ?>-<?= $oi ?>"><?= $letters[$oi] ?></span>
      <?= htmlspecialchars($opt) ?>
    </button>
    <?php endforeach; ?>
  </div>

  <div class="explanation-box <?= $isAnswered ? 'show' : '' ?>" id="expl-<?= $idx ?>">
    💡 <?= htmlspecialchars($q['explanation']) ?>
  </div>
</div>
<?php endforeach; ?>

<div style="text-align:center;margin:2rem 0">
  <button class="btn btn-primary btn-lg" onclick="finishQuiz()">✅ Quizi Tamamla ve Sonuçları Gör</button>
</div>

<script>
let answered = <?= $answeredN ?>;
const total  = <?= $totalQ ?>;

function answerQ(qIdx, optIdx, correct) {
  // Already answered?
  if (document.getElementById(`opt-${qIdx}-0`).disabled) return;

  // Disable all options for this question
  for (let i = 0; i < 4; i++) {
    const btn = document.getElementById(`opt-${qIdx}-${i}`);
    const ltr = document.getElementById(`ltr-${qIdx}-${i}`);
    if (!btn) continue;
    btn.disabled = true;
    if (i === correct) {
      btn.classList.add('correct');
      if (ltr) { ltr.style.background='var(--success)'; ltr.style.color='white'; }
    } else if (i === optIdx) {
      btn.classList.add('wrong');
      if (ltr) { ltr.style.background='var(--danger)'; ltr.style.color='white'; }
    }
  }

  // Show explanation
  const expl = document.getElementById(`expl-${qIdx}`);
  if (expl) expl.classList.add('show');

  // Update progress
  answered++;
  document.getElementById('progressText').textContent = `${answered}/${total} cevaplandı`;
  const pct = Math.round(answered / total * 100);
  document.getElementById('progressBar').style.width = pct + '%';

  // Save to server (fire-and-forget)
  fetch('index.php?page=quiz', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: `action=answer&q_index=${qIdx}&answer=${optIdx}`
  });
}

function finishQuiz() {
  if (answered < total) {
    const unanswered = total - answered;
    if (!confirm(`${unanswered} soruyu henüz cevaplamadın. Yine de bitirmek istiyor musun?`)) return;
  }
  document.getElementById('finishForm').submit();
}
</script>

<?php endif; ?>
