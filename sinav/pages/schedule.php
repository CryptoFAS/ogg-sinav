<?php
declare(strict_types=1);

$startDate = $_COOKIE['start_date'] ?? date('Y-m-d');
$examDate  = $_COOKIE['exam_date']  ?? null;

/* ── Day difference ── */
$today     = new DateTime(date('Y-m-d'));
$startDT   = new DateTime($startDate);
$daysLeft  = null;
$totalDays = null;

if ($examDate) {
    $examDT   = new DateTime($examDate);
    $daysLeft = (int)$today->diff($examDT)->days * ($today <= $examDT ? 1 : -1);
    $totalDays = max(1, (int)$startDT->diff($examDT)->days);
}

/* ══════════════════════════════════════════════════
   Dynamic schedule generator
   ══════════════════════════════════════════════════ */
function buildSchedule(string $startDate, string $examDate): array {
    $start = new DateTime($startDate);
    $exam  = new DateTime($examDate);
    $total = max(1, (int)$start->diff($exam)->days);

    /* Topic pool – each entry = one study session */
    $topicSessions = [
        ['topic'=>'hukuk',     'icon'=>'⚖️',  'color'=>'#1e3a5f', 'label'=>'Hukuki Bilgiler',       'subtopics'=>[
            '5188 Sayılı Kanun – Temel Maddeler',
            '5188 Sayılı Kanun – Yetki & Silah',
            'TCK – Suç, Ceza ve Meşru Müdafaa',
            'PVSK (2559) ve Diğer Mevzuat',
            'Yakalama, Arama ve İfade Alma',
            '5188 Uygulamaları & Örnek Olaylar',
        ]],
        ['topic'=>'koruma',    'icon'=>'🛡️', 'color'=>'#2c3e50', 'label'=>'Koruma & Güvenlik',     'subtopics'=>[
            'Giriş Kontrolü & Erişim Yönetimi',
            'VIP Koruma Protokolleri',
            'Kalabalık Kontrolü & Olay Yönetimi',
            'CCTV & Güvenlik Sistemleri',
        ]],
        ['topic'=>'ilkyardim', 'icon'=>'🏥',  'color'=>'#c0392b', 'label'=>'İlk Yardım',            'subtopics'=>[
            'Temel Yaşam Desteği (KPR)',
            'Kırık, Yanık ve Kanama',
        ]],
        ['topic'=>'yangin',    'icon'=>'🔥',  'color'=>'#e67e22', 'label'=>'Yangın Bilgisi',         'subtopics'=>[
            'Yangın Sınıfları & Söndürücüler',
            'Tahliye Prosedürleri & Önleme',
        ]],
        ['topic'=>'trafik',    'icon'=>'🚦',  'color'=>'#27ae60', 'label'=>'Trafik & Çevre',         'subtopics'=>[
            'Hız Sınırları & Trafik Kuralları',
            'Kaza & Ceza Uygulamaları',
        ]],
        ['topic'=>'silah',     'icon'=>'🔫',  'color'=>'#7f8c8d', 'label'=>'Silah Bilgisi',          'subtopics'=>[
            'Silah Çeşitleri & Güvenlik',
            'Silah Kullanım Kuralları',
        ]],
        ['topic'=>'iletisim',  'icon'=>'📡',  'color'=>'#8e44ad', 'label'=>'İletişim & Alarm',       'subtopics'=>['Telsiz & Alarm Sistemleri']],
        ['topic'=>'psikoloji', 'icon'=>'🧠',  'color'=>'#16a085', 'label'=>'Davranış Bilimleri',     'subtopics'=>['Kriz & Psikoloji']],
    ];

    /* Build a weighted flat list of day tasks */
    $sessionList = [];
    foreach ($topicSessions as $ts) {
        foreach ($ts['subtopics'] as $sub) {
            $sessionList[] = [
                'type'    => 'study',
                'topic'   => $ts['topic'],
                'icon'    => $ts['icon'],
                'color'   => $ts['color'],
                'label'   => $ts['label'],
                'task'    => $sub,
                'duration'=> '90 dk',
            ];
        }
    }

    /* Plan builder */
    $days    = [];
    $current = clone $start;
    $studyIdx = 0;
    $quizEvery = 4;   // insert quiz every N study days
    $studySince = 0;
    $mockCount = 0;

    $examPhaseStart = clone $exam;
    $examPhaseStart->modify('-7 days');

    for ($d = 0; $d < $total; $d++) {
        $dateStr  = $current->format('Y-m-d');
        $dayLabel = strftime_compat($current); // Mon, Tue…
        $isLast2  = $d >= ($total - 2);
        $isExamPhase = $current >= $examPhaseStart;

        if ($d === $total - 1) {
            // Exam day
            $days[] = makeDay($dateStr, $dayLabel, '🏆', '#c9a84c', 'SINAV GÜNÜ', 'Sınav günü! Erken kalk, sakin ol.', '—', 'exam');
        } elseif ($d === $total - 2) {
            // Day before exam
            $days[] = makeDay($dateStr, $dayLabel, '📖', '#3498db', 'Son Tekrar', 'Notları gözden geçir, erkenden uyu.', '30 dk', 'review');
        } elseif ($isExamPhase && $mockCount < 2 && ($d % 2 === 0)) {
            // Mock exam in last week (up to 2)
            $mockCount++;
            $days[] = makeDay($dateStr, $dayLabel, '📝', '#e74c3c', "Deneme Sınavı #{$mockCount}", '100 soru tam süre – gerçek sınav koşulları.', '90 dk', 'mock');
        } elseif ($isExamPhase) {
            // Last week: review weak topics
            $days[] = makeDay($dateStr, $dayLabel, '🔄', '#9b59b6', 'Zayıf Konu Tekrarı', 'Yanlış cevaplarını ve zayıf konularını tekrar et.', '60 dk', 'review');
        } elseif ($studySince > 0 && $studySince % $quizEvery === 0) {
            // Quiz day
            $days[] = makeDay($dateStr, $dayLabel, '⚡', '#f39c12', 'Mini Quiz Günü', 'Bu haftaki konulardan mini quiz çöz.', '45 dk', 'quiz');
            $studySince = 0;
        } elseif ($studyIdx < count($sessionList)) {
            $s = $sessionList[$studyIdx++];
            $days[] = makeDay($dateStr, $dayLabel, $s['icon'], $s['color'], $s['label'], $s['task'], $s['duration'], 'study', $s['topic']);
            $studySince++;
        } else {
            // All topics covered – general review
            $days[] = makeDay($dateStr, $dayLabel, '🔄', '#2980b9', 'Genel Tekrar', 'Tüm konuları kısaca gözden geçir.', '60 dk', 'review');
            $studySince++;
        }

        $current->modify('+1 day');
    }

    return $days;
}

function makeDay(string $date, string $dayLabel, string $icon, string $color, string $topic, string $task, string $dur, string $type, string $topicId = ''): array {
    return compact('date','dayLabel','icon','color','topic','task','dur','type','topicId');
}

function strftime_compat(DateTime $dt): string {
    $days = ['Pazar','Pazartesi','Salı','Çarşamba','Perşembe','Cuma','Cumartesi'];
    return $days[(int)$dt->format('w')];
}

$schedule = ($examDate && $startDate < $examDate) ? buildSchedule($startDate, $examDate) : [];

/* Group by week */
$weeks = [];
foreach ($schedule as $i => $day) {
    $weekNum = intdiv($i, 7);
    $weeks[$weekNum][] = $day;
}

$typeStyle = [
    'study'  => ['bg'=>'rgba(52,152,219,0.15)',  'border'=>'#3498db', 'badge'=>'Ders'],
    'quiz'   => ['bg'=>'rgba(243,156,18,0.15)',   'border'=>'#f39c12', 'badge'=>'⚡ Quiz'],
    'mock'   => ['bg'=>'rgba(231,76,60,0.15)',    'border'=>'#e74c3c', 'badge'=>'📝 Deneme'],
    'review' => ['bg'=>'rgba(155,89,182,0.15)',   'border'=>'#9b59b6', 'badge'=>'🔄 Tekrar'],
    'exam'   => ['bg'=>'rgba(201,168,76,0.15)',   'border'=>'#c9a84c', 'badge'=>'🏆 SINAV'],
];

$todayStr = date('Y-m-d');
?>

<h2 class="section-title">📅 Çalışma Takvimi</h2>

<!-- Date form -->
<div class="card" style="margin-bottom:1.5rem">
  <h3 style="margin-bottom:1rem;font-size:1.05rem">Sınav Tarihinizi Girerek Kişisel Takvim Oluşturun</h3>
  <form method="POST" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end">
    <div>
      <label style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:0.4rem">📅 Çalışmaya Başlama</label>
      <input type="date" name="start_date" value="<?= htmlspecialchars($startDate) ?>"
        style="background:var(--bg-card2);border:1px solid var(--border);color:var(--text);padding:0.65rem 1rem;border-radius:8px;font-size:0.95rem;font-family:inherit">
    </div>
    <div>
      <label style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:0.4rem">🎯 Sınav Tarihi</label>
      <input type="date" name="exam_date" value="<?= htmlspecialchars($examDate ?? '') ?>"
        style="background:var(--bg-card2);border:1px solid var(--border);color:var(--text);padding:0.65rem 1rem;border-radius:8px;font-size:0.95rem;font-family:inherit">
    </div>
    <button type="submit" class="btn btn-primary">📅 Takvimi Oluştur</button>
    <?php if ($examDate): ?>
    <a href="index.php?page=schedule&clear=1" class="btn btn-secondary" onclick="if(confirm('Takvimi sıfırlamak istiyor musun?')) { fetch('index.php?clear_schedule=1'); }">Sıfırla</a>
    <?php endif; ?>
  </form>
</div>

<?php if (!$examDate): ?>
<div class="alert alert-info" style="text-align:center;padding:2.5rem">
  📅 <strong>Sınav tarihinizi girin</strong> ve size özel gün gün çalışma takvimi oluşturulsun.<br>
  <span style="font-size:0.85rem;color:var(--text-muted)">Takvim, kalan günlerinize ve konu ağırlıklarına göre otomatik planlanır.</span>
</div>

<?php else: ?>

<!-- Stats bar -->
<?php if ($daysLeft !== null && $daysLeft > 0): ?>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem">
  <div class="card" style="text-align:center;padding:1rem">
    <div style="font-size:2rem;font-weight:900;color:var(--accent)"><?= $daysLeft ?></div>
    <div style="font-size:0.78rem;color:var(--text-muted)">Gün Kaldı</div>
  </div>
  <div class="card" style="text-align:center;padding:1rem">
    <div style="font-size:2rem;font-weight:900;color:var(--info)"><?= count(array_filter($schedule, fn($d) => $d['type']==='study')) ?></div>
    <div style="font-size:0.78rem;color:var(--text-muted)">Ders Günü</div>
  </div>
  <div class="card" style="text-align:center;padding:1rem">
    <div style="font-size:2rem;font-weight:900;color:var(--warning)"><?= count(array_filter($schedule, fn($d) => $d['type']==='quiz')) ?></div>
    <div style="font-size:0.78rem;color:var(--text-muted)">Quiz Günü</div>
  </div>
  <div class="card" style="text-align:center;padding:1rem">
    <div style="font-size:2rem;font-weight:900;color:var(--danger)"><?= count(array_filter($schedule, fn($d) => $d['type']==='mock')) ?></div>
    <div style="font-size:0.78rem;color:var(--text-muted)">Deneme Sınavı</div>
  </div>
</div>

<div class="alert alert-<?= $daysLeft > 21 ? 'info' : ($daysLeft > 7 ? 'warning' : 'danger') ?>">
  <?= $daysLeft > 21 ? 'ℹ️' : ($daysLeft > 7 ? '⚠️' : '🚨') ?>
  <strong><?= $daysLeft ?> gün kaldı.</strong>
  <?php if ($daysLeft > 21): ?>
    Harika! Planlı ve düzenli çalışmak için yeterli zamanınız var.
  <?php elseif ($daysLeft > 7): ?>
    Kritik süreç! Her günü plana göre tam verimli kullan.
  <?php else: ?>
    Son sprint! Yoğun tekrar ve deneme sınavlarına odaklan.
  <?php endif; ?>
</div>

<?php elseif ($daysLeft !== null && $daysLeft <= 0): ?>
<div class="alert alert-warning">⚠️ Girdiğiniz sınav tarihi geçmiş. Lütfen yeni bir tarih girin.</div>
<?php endif; ?>

<!-- Legend -->
<div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-bottom:1.5rem">
  <?php foreach ($typeStyle as $type => $ts): ?>
  <span style="display:inline-flex;align-items:center;gap:0.4rem;padding:0.3rem 0.7rem;border-radius:20px;border:1px solid <?= $ts['border'] ?>;background:<?= $ts['bg'] ?>;font-size:0.78rem;font-weight:600;color:<?= $ts['border'] ?>">
    <?= $ts['badge'] ?>
  </span>
  <?php endforeach; ?>
  <span style="font-size:0.78rem;color:var(--text-muted);display:flex;align-items:center">· Tamamlananları checkbox ile işaretle (tarayıcıda kalır)</span>
</div>

<!-- Schedule by week -->
<?php foreach ($weeks as $wk => $wdays): ?>
<div style="margin-bottom:2rem">
  <div class="week-header">
    <span class="week-number">HAFTA <?= $wk + 1 ?></span>
    <div>
      <span style="font-size:0.9rem;font-weight:600"><?= $wdays[0]['date'] ?> – <?= end($wdays)['date'] ?></span>
      <span style="font-size:0.78rem;color:var(--text-muted);margin-left:0.75rem">
        <?= count(array_filter($wdays, fn($d)=>$d['type']==='study')) ?> ders ·
        <?= count(array_filter($wdays, fn($d)=>$d['type']==='quiz')) ?> quiz ·
        <?= count(array_filter($wdays, fn($d)=>in_array($d['type'],['mock','exam']))) ?> sınav
      </span>
    </div>
  </div>

  <?php foreach ($wdays as $day):
    $ts      = $typeStyle[$day['type']] ?? $typeStyle['study'];
    $isToday = $day['date'] === $todayStr;
    $isPast  = $day['date'] < $todayStr;
    $dayId   = 'day-' . $day['date'];
  ?>
  <div style="display:grid;grid-template-columns:auto 44px 1fr auto;align-items:center;gap:1rem;
              padding:0.85rem 1.25rem;border-radius:10px;margin-bottom:0.5rem;
              background:<?= $ts['bg'] ?>;
              border:1.5px solid <?= $isToday ? 'var(--accent)' : ($isPast ? 'rgba(255,255,255,0.06)' : $ts['border']) ?>;
              opacity:<?= $isPast && $day['type']!=='exam' ? '0.65' : '1' ?>;
              transition:all 0.2s"
       id="row-<?= $dayId ?>">

    <!-- Date -->
    <div style="min-width:80px">
      <div style="font-weight:800;font-size:0.88rem;color:<?= $isToday ? 'var(--accent)' : 'var(--text)' ?>">
        <?= $day['dayLabel'] ?>
        <?= $isToday ? '<span style="font-size:0.7rem;background:var(--accent);color:var(--primary);padding:0.1rem 0.4rem;border-radius:4px;margin-left:0.25rem">BUGÜN</span>' : '' ?>
      </div>
      <div style="font-size:0.75rem;color:var(--text-muted)"><?= $day['date'] ?></div>
    </div>

    <!-- Icon -->
    <div style="width:40px;height:40px;border-radius:10px;background:<?= $day['color'] ?>33;display:flex;align-items:center;justify-content:center;font-size:1.3rem">
      <?= $day['icon'] ?>
    </div>

    <!-- Content -->
    <div>
      <div style="font-weight:700;font-size:0.93rem"><?= htmlspecialchars($day['topic']) ?></div>
      <div style="font-size:0.82rem;color:var(--text-muted)"><?= htmlspecialchars($day['task']) ?></div>
      <?php if ($day['type']==='quiz' && $day['topicId']): ?>
        <a href="index.php?page=quiz&topic=<?= $day['topicId'] ?>" style="font-size:0.75rem;color:var(--accent);text-decoration:none">→ Quiz'i aç</a>
      <?php elseif ($day['type']==='quiz'): ?>
        <a href="index.php?page=quiz" style="font-size:0.75rem;color:var(--accent);text-decoration:none">→ Quiz sayfasına git</a>
      <?php elseif ($day['type']==='mock'): ?>
        <a href="index.php?page=exam" style="font-size:0.75rem;color:var(--danger);text-decoration:none">→ Deneme sınavını başlat</a>
      <?php endif; ?>
    </div>

    <!-- Right: duration + checkbox -->
    <div style="display:flex;align-items:center;gap:0.75rem">
      <span style="font-size:0.78rem;color:var(--text-muted);white-space:nowrap">⏱ <?= $day['dur'] ?></span>
      <?php if ($day['type'] !== 'exam'): ?>
      <label style="cursor:pointer;display:flex;align-items:center" title="Tamamlandı olarak işaretle">
        <input type="checkbox" class="day-check" data-id="<?= $dayId ?>"
               style="width:18px;height:18px;accent-color:var(--success);cursor:pointer">
      </label>
      <?php else: ?>
      <span style="font-size:1.2rem">🎯</span>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endforeach; ?>

<?php if (empty($schedule)): ?>
<div class="alert alert-warning">Sınav tarihi başlangıç tarihinden önce olamaz. Lütfen tarihleri kontrol edin.</div>
<?php endif; ?>

<?php endif; /* examDate */ ?>

<!-- Konu öncelik tablosu -->
<div class="divider"></div>
<h2 class="section-title">📈 Konu Ağırlıkları</h2>
<div class="card">
  <?php
  $topicWeights = [
    ['icon'=>'⚖️','name'=>'Hukuki Bilgiler',       'pct'=>30,'color'=>'#3498db'],
    ['icon'=>'🛡️','name'=>'Koruma & Güvenlik',     'pct'=>20,'color'=>'#2c3e50'],
    ['icon'=>'🏥','name'=>'İlk Yardım',            'pct'=>10,'color'=>'#e74c3c'],
    ['icon'=>'🔥','name'=>'Yangın Bilgisi',         'pct'=>10,'color'=>'#e67e22'],
    ['icon'=>'🚦','name'=>'Trafik ve Çevre',        'pct'=>10,'color'=>'#27ae60'],
    ['icon'=>'🔫','name'=>'Silah Bilgisi',          'pct'=>10,'color'=>'#7f8c8d'],
    ['icon'=>'📡','name'=>'İletişim & Alarm',       'pct'=> 5,'color'=>'#8e44ad'],
    ['icon'=>'🧠','name'=>'Davranış Bilimleri',     'pct'=> 5,'color'=>'#16a085'],
  ];
  foreach ($topicWeights as $tw): ?>
  <div style="display:flex;align-items:center;gap:1rem;margin-bottom:0.9rem">
    <span style="font-size:1.2rem;width:28px;text-align:center"><?= $tw['icon'] ?></span>
    <div style="flex:1">
      <div style="display:flex;justify-content:space-between;margin-bottom:0.3rem">
        <span style="font-size:0.88rem;font-weight:600"><?= $tw['name'] ?></span>
        <span style="font-size:0.8rem;color:var(--accent);font-weight:700">~%<?= $tw['pct'] ?></span>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" style="width:<?= $tw['pct'] ?>%;background:<?= $tw['color'] ?>"></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <div style="margin-top:0.75rem;font-size:0.8rem;color:var(--text-muted)">
    * Yüzdeler yaklaşık değerlerdir. Gerçek sınavda soru dağılımı sınava göre değişebilir.
  </div>
</div>

<script>
/* Restore checkboxes from localStorage */
document.querySelectorAll('.day-check').forEach(cb => {
  const id = cb.dataset.id;
  if (localStorage.getItem(id) === '1') {
    cb.checked = true;
    markRowDone(id, true);
  }
  cb.addEventListener('change', () => {
    localStorage.setItem(id, cb.checked ? '1' : '0');
    markRowDone(id, cb.checked);
  });
});

function markRowDone(id, done) {
  const row = document.getElementById('row-' + id);
  if (!row) return;
  row.style.opacity = done ? '0.45' : '';
  row.style.textDecoration = done ? 'line-through' : '';
}
</script>
