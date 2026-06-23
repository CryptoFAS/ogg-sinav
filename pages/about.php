<section class="page-hero" style="--bg:url('https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=1800&q=80');">
    <div class="hero-layer"></div>
    <div class="container reveal">
        <p class="eyebrow"><?= htmlspecialchars($t['about_eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
        <h1><?= htmlspecialchars($t['about_title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="lead"><?= htmlspecialchars($t['about_intro'], ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
</section>

<section class="section dark">
    <div class="container split reveal">
        <div>
            <h2><?= htmlspecialchars($t['about_story_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= htmlspecialchars($t['about_story_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <img src="https://images.unsplash.com/photo-1523413651479-597eb2da0ad6?auto=format&fit=crop&w=1200&q=80" alt="Stone workshop">
    </div>
</section>

<section class="section">
    <div class="container card-grid">
        <article class="card reveal">
            <h3><?= htmlspecialchars($t['about_value_1_title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?= htmlspecialchars($t['about_value_1_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
        <article class="card reveal">
            <h3><?= htmlspecialchars($t['about_value_2_title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?= htmlspecialchars($t['about_value_2_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
        <article class="card reveal">
            <h3><?= htmlspecialchars($t['about_value_3_title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?= htmlspecialchars($t['about_value_3_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
    </div>
</section>