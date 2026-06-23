<?php
declare(strict_types=1);
ini_set('session.save_path', '/tmp');
session_start();

/* ════════════════════════════════════════════════════
   1. Pre-render routing — all redirects BEFORE output
   ════════════════════════════════════════════════════ */
$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'schedule', 'quiz', 'exam', 'results', 'lessons'];
if (!in_array($page, $allowedPages)) $page = 'home';

/* ── Clear schedule ── */
if (isset($_GET['clear_schedule'])) {
    setcookie('start_date', '', time() - 3600, '/');
    setcookie('exam_date',  '', time() - 3600, '/');
    unset($_COOKIE['start_date'], $_COOKIE['exam_date']);
    header('Location: index.php?page=schedule');
    exit;
}

/* ── Schedule date save ── */
if ($page === 'schedule' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $sd = trim($_POST['start_date'] ?? '');
    $ed = trim($_POST['exam_date']  ?? '');
    if ($sd && $ed && $sd < $ed) {
        $expire = time() + (365 * 24 * 3600);
        setcookie('start_date', $sd, $expire, '/');
        setcookie('exam_date',  $ed, $expire, '/');
        $_COOKIE['start_date'] = $sd;
        $_COOKIE['exam_date']  = $ed;
    }
    header('Location: index.php?page=schedule');
    exit;
}

/* ── Quiz actions ── */
if ($page === 'quiz' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'start_quiz') {
        $questionsData = json_decode(file_get_contents(__DIR__ . '/data/questions.json'), true);
        $allQ = $questionsData['questions'];
        $t    = $_POST['topic'] ?? 'all';
        $pool = ($t && $t !== 'all')
            ? array_values(array_filter($allQ, fn($q) => $q['topic'] === $t))
            : $allQ;
        shuffle($pool);
        $_SESSION['quiz'] = [
            'questions'  => array_slice($pool, 0, min(10, count($pool))),
            'answers'    => [],
            'topic'      => $t,
            'started_at' => time(),
        ];
        header('Location: index.php?page=quiz');
        exit;
    }

    if ($action === 'answer' && isset($_SESSION['quiz'])) {
        $idx    = (int)($_POST['q_index'] ?? -1);
        $answer = isset($_POST['answer']) ? (int)$_POST['answer'] : -1;
        if ($idx >= 0 && $answer >= 0) {
            $_SESSION['quiz']['answers'][$idx] = $answer;
        }
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'answered' => count($_SESSION['quiz']['answers'])]);
        exit;
    }

    if ($action === 'finish_quiz' && isset($_SESSION['quiz'])) {
        $quiz      = $_SESSION['quiz'];
        $questions = $quiz['questions'];
        $answers   = $quiz['answers'];
        $correct   = 0;
        $byTopic   = [];
        foreach ($questions as $i => $q) {
            $t = $q['topic'];
            if (!isset($byTopic[$t])) $byTopic[$t] = ['correct'=>0,'total'=>0];
            $byTopic[$t]['total']++;
            if (isset($answers[$i]) && (int)$answers[$i] === (int)$q['answer']) {
                $correct++;
                $byTopic[$t]['correct']++;
            }
        }
        $_SESSION['quiz_result'] = [
            'questions'=>$questions,'answers'=>$answers,'correct'=>$correct,
            'total'=>count($questions),'byTopic'=>$byTopic,
            'duration'=>time()-$quiz['started_at'],'type'=>'quiz',
        ];
        unset($_SESSION['quiz']);
        header('Location: index.php?page=results');
        exit;
    }

    if ($action === 'discard_quiz') {
        unset($_SESSION['quiz']);
        header('Location: index.php?page=quiz');
        exit;
    }
}

/* ── Exam actions ── */
if ($page === 'exam' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'start_exam') {
        $questionsData = json_decode(file_get_contents(__DIR__ . '/data/questions.json'), true);
        $pool = $questionsData['questions'];
        shuffle($pool);
        while (count($pool) < 100) {
            $extra = $questionsData['questions'];
            shuffle($extra);
            $pool = array_merge($pool, $extra);
        }
        $_SESSION['exam'] = [
            'questions'  => array_values(array_slice($pool, 0, 100)),
            'answers'    => [],
            'started_at' => time(),
            'duration'   => 90 * 60,
        ];
        header('Location: index.php?page=exam');
        exit;
    }

    if ($action === 'save_answer' && isset($_SESSION['exam'])) {
        $idx    = (int)($_POST['q_index'] ?? -1);
        $answer = isset($_POST['answer']) ? (int)$_POST['answer'] : -1;
        if ($idx >= 0) {
            if ($answer >= 0) $_SESSION['exam']['answers'][$idx] = $answer;
            else              unset($_SESSION['exam']['answers'][$idx]);
        }
        $elapsed   = time() - $_SESSION['exam']['started_at'];
        $remaining = max(0, $_SESSION['exam']['duration'] - $elapsed);
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true,'remaining'=>$remaining,'answered'=>count($_SESSION['exam']['answers'])]);
        exit;
    }

    if ($action === 'finish_exam' && isset($_SESSION['exam'])) {
        $exam      = $_SESSION['exam'];
        $questions = $exam['questions'];
        $answers   = $exam['answers'];
        $correct   = 0;
        $byTopic   = [];
        foreach ($questions as $i => $q) {
            $t = $q['topic'];
            if (!isset($byTopic[$t])) $byTopic[$t] = ['correct'=>0,'total'=>0];
            $byTopic[$t]['total']++;
            if (isset($answers[$i]) && (int)$answers[$i] === (int)$q['answer']) {
                $correct++;
                $byTopic[$t]['correct']++;
            }
        }
        $_SESSION['exam_result'] = [
            'questions'=>$questions,'answers'=>$answers,'correct'=>$correct,
            'total'=>count($questions),'byTopic'=>$byTopic,
            'duration'=>time()-$exam['started_at'],'type'=>'exam',
        ];
        unset($_SESSION['exam']);
        header('Location: index.php?page=results');
        exit;
    }

    if ($action === 'discard_exam') {
        unset($_SESSION['exam']);
        header('Location: index.php?page=exam');
        exit;
    }
}

/* Auto-finish exam if time expired */
if ($page === 'exam' && isset($_SESSION['exam'])) {
    $elapsed = time() - $_SESSION['exam']['started_at'];
    if ($elapsed >= $_SESSION['exam']['duration']) {
        $exam      = $_SESSION['exam'];
        $questions = $exam['questions'];
        $answers   = $exam['answers'];
        $correct   = 0; $byTopic = [];
        foreach ($questions as $i => $q) {
            $t = $q['topic'];
            if (!isset($byTopic[$t])) $byTopic[$t] = ['correct'=>0,'total'=>0];
            $byTopic[$t]['total']++;
            if (isset($answers[$i]) && (int)$answers[$i] === (int)$q['answer']) { $correct++; $byTopic[$t]['correct']++; }
        }
        $_SESSION['exam_result'] = ['questions'=>$questions,'answers'=>$answers,'correct'=>$correct,
            'total'=>count($questions),'byTopic'=>$byTopic,'duration'=>$exam['duration'],'type'=>'exam'];
        unset($_SESSION['exam']);
        header('Location: index.php?page=results');
        exit;
    }
}

/* ════════════════════════════════════════════════════
   2. Load data for page rendering
   ════════════════════════════════════════════════════ */
$questionsData = json_decode(file_get_contents(__DIR__ . '/data/questions.json'), true);
$topics        = $questionsData['topics'];
$questions     = $questionsData['questions'];
$totalQuestions = count($questions);
$topicCounts   = [];
foreach ($questions as $q) $topicCounts[$q['topic']] = ($topicCounts[$q['topic']] ?? 0) + 1;

$examDateSess = $_COOKIE['exam_date'] ?? null;
$daysLeftBanner = null;
if ($examDateSess) {
    $today  = new DateTime(date('Y-m-d'));
    $examDT = new DateTime($examDateSess);
    if ($today <= $examDT) $daysLeftBanner = (int)$today->diff($examDT)->days;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ÖGG Sınav Hazırlık | Özel Güvenlik Görevlisi</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar">
  <a class="navbar-brand" href="index.php">
    <div class="logo-badge">🛡</div>
    <span>ÖGG Hazırlık</span>
  </a>
  <ul class="navbar-nav">
    <li><a href="index.php?page=home"     class="<?= $page==='home'    ?'active':'' ?>">🏠 Ana Sayfa</a></li>
    <li><a href="index.php?page=lessons"  class="<?= $page==='lessons' ?'active':'' ?>">📚 Dersler</a></li>
    <li><a href="index.php?page=schedule" class="<?= $page==='schedule'?'active':'' ?>">📅 Çalışma Takvimi</a></li>
    <li><a href="index.php?page=quiz"     class="<?= $page==='quiz'    ?'active':'' ?>">⚡ Mini Quiz</a></li>
    <li><a href="index.php?page=exam"     class="<?= $page==='exam'    ?'active':'' ?>">📝 Deneme Sınavı</a></li>
  </ul>
  <?php if ($daysLeftBanner !== null): ?>
  <div class="days-badge" style="margin-left:auto;padding:0.3rem 0.8rem;background:rgba(201,168,76,0.15);border:1px solid var(--accent);border-radius:8px;font-size:0.82rem;font-weight:700;color:var(--accent)">
    ⏰ <?= $daysLeftBanner ?> gün kaldı
  </div>
  <?php endif; ?>
  <button class="nav-hamburger" id="hamburgerBtn" aria-label="Menü" onclick="toggleMobileMenu()">☰</button>
</nav>

<!-- Mobile slide-down menu -->
<nav class="mobile-menu" id="mobileMenu">
  <a href="index.php?page=home"     class="<?= $page==='home'    ?'active':'' ?>">🏠 Ana Sayfa</a>
  <a href="index.php?page=lessons"  class="<?= $page==='lessons' ?'active':'' ?>">📚 Dersler</a>
  <a href="index.php?page=schedule" class="<?= $page==='schedule'?'active':'' ?>">📅 Çalışma Takvimi</a>
  <a href="index.php?page=quiz"     class="<?= $page==='quiz'    ?'active':'' ?>">⚡ Mini Quiz</a>
  <a href="index.php?page=exam"     class="<?= $page==='exam'    ?'active':'' ?>">📝 Deneme Sınavı</a>
  <?php if ($daysLeftBanner !== null): ?>
  <div style="margin:0.5rem 0;padding:0.6rem 1rem;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);border-radius:8px;font-size:0.85rem;font-weight:700;color:var(--accent)">
    ⏰ Sınavınıza <?= $daysLeftBanner ?> gün kaldı
  </div>
  <?php endif; ?>
</nav>

<script>
function toggleMobileMenu() {
  const menu = document.getElementById('mobileMenu');
  const btn  = document.getElementById('hamburgerBtn');
  const open = menu.classList.toggle('open');
  btn.textContent = open ? '✕' : '☰';
}
// Close menu on outside click
document.addEventListener('click', function(e) {
  const menu = document.getElementById('mobileMenu');
  const btn  = document.getElementById('hamburgerBtn');
  if (menu.classList.contains('open') && !menu.contains(e.target) && !btn.contains(e.target)) {
    menu.classList.remove('open');
    btn.textContent = '☰';
  }
});
</script>

<main class="container">

<?php if ($page === 'home'): ?>

<?php if ($daysLeftBanner !== null): ?>
<div class="alert alert-<?= $daysLeftBanner>14?'info':($daysLeftBanner>7?'warning':'danger') ?>" style="margin-bottom:1.5rem">
  ⏰ Sınavınıza <strong><?= $daysLeftBanner ?> gün</strong> kaldı (<?= htmlspecialchars($examDateSess) ?>).
  <?= $daysLeftBanner>14?'Düzenli çalışmaya devam edin.':($daysLeftBanner>7?'Kritik süreç — her günü verimli kullanın!':'🚨 Son sprint! Yoğun tekrar ve denemeye odaklan.') ?>
  <a href="index.php?page=schedule" style="color:var(--accent);text-decoration:none;font-weight:700;margin-left:0.5rem">Takvimi gör →</a>
</div>
<?php elseif (!$examDateSess): ?>
<div class="alert alert-info" style="margin-bottom:1.5rem">
  📅 <a href="index.php?page=schedule" style="color:var(--accent);font-weight:700">Sınav tarihinizi girerek</a> kişisel çalışma takviminizi oluşturun!
</div>
<?php endif; ?>

<div class="hero">
  <h1>Özel Güvenlik Görevlisi<br><span>Sınav Hazırlık Sistemi</span></h1>
  <p>Gerçek sınav formatında sorular, konu bazlı mini quizler ve kişiselleştirilmiş çalışma takvimi ile sınavı kazanmaya hazırlan.</p>
  <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
    <a href="index.php?page=lessons"  class="btn btn-primary btn-lg">📚 Ders Notları</a>
    <a href="index.php?page=schedule" class="btn btn-secondary btn-lg">📅 Çalışma Takvimi</a>
    <a href="index.php?page=quiz"     class="btn btn-secondary btn-lg">⚡ Mini Quiz</a>
    <a href="index.php?page=exam"     class="btn btn-secondary btn-lg">📝 Deneme Sınavı</a>
  </div>
</div>

<div class="alert alert-info">
  ℹ️ <strong>Gerçek Sınav:</strong> Özel Güvenlik Temel Eğitimi Sınavı —
  <strong>100 soru</strong>, <strong>90 dakika</strong>, geçme notu <strong>70/100</strong>.
  Her doğru = 1 puan. Yanlış cevap puanı düşürmez.
</div>

<h2 class="section-title">📊 Soru Bankası</h2>
<div class="grid grid-4">
  <div class="card" style="text-align:center">
    <div style="font-size:2.5rem;font-weight:900;color:var(--accent)"><?= $totalQuestions ?></div>
    <div style="color:var(--text-muted);font-size:0.88rem;margin-top:0.25rem">Toplam Soru</div>
  </div>
  <div class="card" style="text-align:center">
    <div style="font-size:2.5rem;font-weight:900;color:var(--info)"><?= count($topics) ?></div>
    <div style="color:var(--text-muted);font-size:0.88rem;margin-top:0.25rem">Konu Başlığı</div>
  </div>
  <div class="card" style="text-align:center">
    <div style="font-size:2.5rem;font-weight:900;color:var(--success)">70</div>
    <div style="color:var(--text-muted);font-size:0.88rem;margin-top:0.25rem">Geçme Puanı</div>
  </div>
  <div class="card" style="text-align:center">
    <div style="font-size:2.5rem;font-weight:900;color:var(--warning)">90</div>
    <div style="color:var(--text-muted);font-size:0.88rem;margin-top:0.25rem">Sınav Süresi (dk)</div>
  </div>
</div>

<div class="divider"></div>
<h2 class="section-title">📚 Konular</h2>
<div class="grid grid-2">
<?php foreach ($topics as $topic): ?>
  <a href="index.php?page=quiz&topic=<?= $topic['id'] ?>" style="text-decoration:none">
  <div class="topic-card">
    <div class="topic-icon" style="background:<?= $topic['color'] ?>22;color:<?= $topic['color'] ?>"><?= $topic['icon'] ?></div>
    <div class="topic-info" style="flex:1">
      <h4><?= htmlspecialchars($topic['name']) ?></h4>
      <p><?= htmlspecialchars($topic['description']) ?></p>
      <div style="margin-top:0.5rem">
        <div class="progress-bar">
          <div class="progress-fill" style="width:<?= $topic['weight'] ?>%"></div>
        </div>
        <span style="font-size:0.75rem;color:var(--text-muted)"><?= $topicCounts[$topic['id']] ?? 0 ?> soru &nbsp;·&nbsp; Sınavda ~%<?= $topic['weight'] ?></span>
      </div>
    </div>
    <span class="stat-badge badge-gold" style="flex-shrink:0">Quiz →</span>
  </div>
  </a>
<?php endforeach; ?>
</div>

<div class="divider"></div>
<h2 class="section-title">🚀 Nasıl Çalışır?</h2>
<div class="grid grid-3">
  <div class="card">
    <div class="card-icon">📅</div>
    <h3>1. Takvim Oluştur</h3>
    <p>Sınav tarihinizi girerek kalan her güne özel, konu ağırlıklarına göre otomatik hazırlanan çalışma planı alın.</p>
  </div>
  <div class="card">
    <div class="card-icon">⚡</div>
    <h3>2. Mini Quizlerle Çalış</h3>
    <p>Her konudan 10'ar soruluk mini quizler çöz. Anlık geri bildirimle eksiklerini keşfet, açıklamalarla öğren.</p>
  </div>
  <div class="card">
    <div class="card-icon">📝</div>
    <h3>3. Gerçek Sınav Simülasyonu</h3>
    <p>100 soru, 90 dakika, gerçek format. Sınav sonunda konu bazlı detaylı analiz ve zayıf alan önerileri alırsın.</p>
  </div>
</div>

<?php elseif ($page === 'schedule'): ?>
<?php include __DIR__ . '/pages/schedule.php'; ?>

<?php elseif ($page === 'quiz'): ?>
<?php include __DIR__ . '/pages/quiz.php'; ?>

<?php elseif ($page === 'exam'): ?>
<?php include __DIR__ . '/pages/exam.php'; ?>

<?php elseif ($page === 'results'): ?>
<?php include __DIR__ . '/pages/results.php'; ?>

<?php elseif ($page === 'lessons'): ?>
<?php include __DIR__ . '/pages/lessons.php'; ?>

<?php endif; ?>

</main>

<footer style="text-align:center;padding:2rem;color:var(--text-muted);font-size:0.8rem;border-top:1px solid var(--border);margin-top:4rem">
  ÖGG Sınav Hazırlık &nbsp;·&nbsp; 5188 Sayılı Kanun kapsamında hazırlanmıştır &nbsp;·&nbsp; <?= date('Y') ?>
</footer>

</body>
</html>
