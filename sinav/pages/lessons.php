<?php
declare(strict_types=1);

$lessons   = require __DIR__ . '/../data/lessons.php';
$topicId   = $_GET['topic'] ?? null;
$lesson    = $topicId ? ($lessons[$topicId] ?? null) : null;

// ── Helper: render a section ────────────────────────────────
function renderSection(array $sec): void {
    $type = $sec['type'] ?? 'text';

    echo '<div class="lesson-section">';
    echo '<h3 class="lesson-section-title">' . htmlspecialchars($sec['title']) . '</h3>';

    switch ($type) {

        case 'text':
            echo '<div class="lesson-text">' . $sec['content'] . '</div>';
            break;

        case 'alert':
            $color = match($sec['color'] ?? '') {
                'danger'  => '#e74c3c',
                'warning' => '#f39c12',
                'success' => '#27ae60',
                default   => '#3498db',
            };
            echo '<div class="lesson-alert" style="border-color:' . $color . ';background:' . $color . '18">';
            echo $sec['content'];
            echo '</div>';
            break;

        case 'table':
            echo '<div style="overflow-x:auto"><table class="lesson-table"><thead><tr>';
            foreach ($sec['headers'] as $h) {
                echo '<th>' . htmlspecialchars($h) . '</th>';
            }
            echo '</tr></thead><tbody>';
            foreach ($sec['rows'] as $row) {
                echo '<tr>';
                foreach ($row as $cell) {
                    echo '<td>' . htmlspecialchars($cell) . '</td>';
                }
                echo '</tr>';
            }
            echo '</tbody></table></div>';
            break;

        case 'steps':
            echo '<div class="lesson-steps">';
            foreach ($sec['items'] as $step) {
                echo '<div class="lesson-step">';
                echo '<div class="step-num">' . htmlspecialchars($step['num']) . '</div>';
                echo '<div class="step-body">';
                echo '<div class="step-title">' . htmlspecialchars($step['title']) . '</div>';
                echo '<div class="step-text">' . htmlspecialchars($step['text']) . '</div>';
                echo '</div></div>';
            }
            echo '</div>';
            break;

        case 'cards':
            echo '<div class="lesson-cards">';
            foreach ($sec['items'] as $card) {
                echo '<div class="lesson-card">';
                echo '<div class="lesson-card-icon">' . $card['icon'] . '</div>';
                echo '<div class="lesson-card-title">' . htmlspecialchars($card['title']) . '</div>';
                echo '<div class="lesson-card-text">' . htmlspecialchars($card['text']) . '</div>';
                echo '</div>';
            }
            echo '</div>';
            break;

        case 'accordion':
            $uid = uniqid('acc_');
            echo '<div class="lesson-accordion" id="' . $uid . '">';
            foreach ($sec['items'] as $i => $item) {
                $aid = $uid . '_' . $i;
                echo '<div class="acc-item">';
                echo '<button class="acc-header" onclick="toggleAcc(\'' . $aid . '\')">';
                echo '<span>' . htmlspecialchars($item['title']) . '</span>';
                echo '<span class="acc-arrow">▼</span>';
                echo '</button>';
                echo '<div class="acc-body" id="' . $aid . '" style="display:none">';
                echo '<p>' . htmlspecialchars($item['text']) . '</p>';
                echo '</div>';
                echo '</div>';
            }
            echo '</div>';
            break;

        case 'list':
            $color = match($sec['color'] ?? '') {
                'danger'  => '#e74c3c',
                'warning' => '#f39c12',
                default   => 'var(--accent)',
            };
            echo '<ul class="lesson-list" style="--list-color:' . $color . '">';
            foreach ($sec['items'] as $item) {
                echo '<li>' . htmlspecialchars($item) . '</li>';
            }
            echo '</ul>';
            break;
    }

    echo '</div>';
}
?>

<?php if ($lesson): /* ── Single lesson view ── */ ?>

<div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap">
  <a href="index.php?page=lessons" class="btn btn-secondary" style="font-size:0.85rem;padding:0.45rem 0.9rem">← Tüm Dersler</a>
  <div style="font-size:0.85rem;color:var(--text-muted)">Dersler /</div>
  <div style="font-weight:700;color:var(--accent)"><?= $lesson['icon'] ?> <?= htmlspecialchars($lesson['title']) ?></div>
</div>

<!-- Lesson header -->
<div class="lesson-hero" style="border-color:<?= htmlspecialchars($lesson['color']) ?>;background:<?= htmlspecialchars($lesson['color']) ?>14">
  <div style="font-size:3.5rem;margin-bottom:0.5rem"><?= $lesson['icon'] ?></div>
  <h2 style="font-size:1.8rem;margin-bottom:0.5rem;color:<?= htmlspecialchars($lesson['color']) ?>"><?= htmlspecialchars($lesson['title']) ?></h2>
  <p style="color:var(--text-muted);font-size:0.9rem"><?= count($lesson['sections']) ?> konu başlığı · Özel Güvenlik Sınavı müfredatı</p>
</div>

<!-- Table of contents -->
<div class="card" style="margin-bottom:1.5rem;padding:1.25rem">
  <div style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-muted);margin-bottom:0.75rem;font-weight:700">İÇİNDEKİLER</div>
  <ol style="list-style:none;display:flex;flex-direction:column;gap:0.4rem;padding:0;margin:0">
    <?php foreach ($lesson['sections'] as $i => $sec): ?>
    <li>
      <a href="#sec-<?= $i ?>" style="color:var(--text-secondary);text-decoration:none;font-size:0.9rem;display:flex;align-items:center;gap:0.5rem;padding:0.2rem 0"
         onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-secondary)'">
        <span style="color:var(--text-muted);font-size:0.78rem;min-width:20px"><?= $i+1 ?>.</span>
        <?= htmlspecialchars($sec['title']) ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ol>
</div>

<!-- Sections -->
<?php foreach ($lesson['sections'] as $i => $sec): ?>
<div id="sec-<?= $i ?>">
  <?php renderSection($sec); ?>
</div>
<?php endforeach; ?>

<!-- Bottom nav -->
<div class="card" style="margin-top:2rem;padding:1.5rem;text-align:center">
  <h3 style="margin-bottom:1rem;font-size:1.05rem">Bu konuyu pekiştirmek için quiz çöz!</h3>
  <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
    <a href="index.php?page=quiz&topic=<?= htmlspecialchars($topicId) ?>" class="btn btn-primary">
      ⚡ <?= htmlspecialchars($lesson['title']) ?> Quiz
    </a>
    <a href="index.php?page=lessons" class="btn btn-secondary">← Diğer Dersler</a>
    <a href="index.php?page=exam" class="btn btn-secondary">📝 Deneme Sınavı</a>
  </div>
</div>

<script>
function toggleAcc(id) {
  const body = document.getElementById(id);
  const header = body.previousElementSibling;
  const arrow = header.querySelector('.acc-arrow');
  const open = body.style.display !== 'none';
  body.style.display = open ? 'none' : 'block';
  if (arrow) arrow.style.transform = open ? '' : 'rotate(180deg)';
}

// Smooth scroll for TOC links
document.querySelectorAll('a[href^="#sec-"]').forEach(a => {
  a.addEventListener('click', e => {
    e.preventDefault();
    const el = document.querySelector(a.getAttribute('href'));
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});
</script>

<?php else: /* ── Lesson listing page ── */ ?>

<h2 class="section-title">📚 Ders Notları</h2>
<p style="color:var(--text-muted);margin-bottom:1.5rem;font-size:0.95rem">
  Özel Güvenlik Görevlisi sınavı için tüm konuları buradan çalışabilirsiniz. Her ders; kanun maddeleri, prosedürler, tablolar ve önemli hatırlatıcılar içerir.
</p>

<div class="lessons-grid">
  <?php foreach ($lessons as $id => $les): ?>
  <a href="index.php?page=lessons&topic=<?= htmlspecialchars($id) ?>" class="lesson-tile" style="border-color:<?= htmlspecialchars($les['color']) ?>22">
    <div class="lesson-tile-top" style="background:<?= htmlspecialchars($les['color']) ?>18;border-bottom:1px solid <?= htmlspecialchars($les['color']) ?>33">
      <div style="font-size:2.8rem;margin-bottom:0.4rem"><?= $les['icon'] ?></div>
      <div style="font-weight:800;font-size:1.05rem;color:<?= htmlspecialchars($les['color']) ?>"><?= htmlspecialchars($les['title']) ?></div>
    </div>
    <div class="lesson-tile-body">
      <div style="font-size:0.82rem;color:var(--text-muted);margin-bottom:0.75rem">
        <?= count($les['sections']) ?> konu başlığı
      </div>
      <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.3rem">
        <?php foreach (array_slice($les['sections'], 0, 3) as $sec): ?>
        <li style="font-size:0.8rem;color:var(--text-secondary);display:flex;align-items:center;gap:0.4rem">
          <span style="color:<?= htmlspecialchars($les['color']) ?>;font-size:0.65rem">▶</span>
          <?= htmlspecialchars($sec['title']) ?>
        </li>
        <?php endforeach; ?>
        <?php if (count($les['sections']) > 3): ?>
        <li style="font-size:0.78rem;color:var(--text-muted)">+ <?= count($les['sections']) - 3 ?> daha...</li>
        <?php endif; ?>
      </ul>
    </div>
    <div class="lesson-tile-footer">
      <span style="font-size:0.82rem;color:<?= htmlspecialchars($les['color']) ?>;font-weight:700">Dersi Aç →</span>
    </div>
  </a>
  <?php endforeach; ?>
</div>

<div class="card" style="margin-top:2rem;padding:1.25rem;background:rgba(201,168,76,0.06);border-color:rgba(201,168,76,0.3)">
  <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap">
    <div style="font-size:1.5rem">💡</div>
    <div>
      <div style="font-weight:700;margin-bottom:0.25rem">Önerilen Çalışma Sırası</div>
      <div style="color:var(--text-muted);font-size:0.88rem">
        <strong style="color:var(--accent)">Hukuk</strong> (sınavın %30'u) →
        <strong style="color:var(--accent)">Koruma</strong> (%20) →
        İlk Yardım, Yangın, Trafik, Silah (%10'ar) →
        İletişim, Psikoloji (%5'er)
      </div>
    </div>
    <a href="index.php?page=schedule" class="btn btn-secondary" style="margin-left:auto;white-space:nowrap">📅 Takvim Oluştur</a>
  </div>
</div>

<?php endif; ?>
