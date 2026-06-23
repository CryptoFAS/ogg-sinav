<section class="page-hero" style="--bg:url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1800&q=80');">
    <div class="hero-layer"></div>
    <div class="container reveal">
        <p class="eyebrow"><?= htmlspecialchars($t['services_eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
        <h1><?= htmlspecialchars($t['services_title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="lead"><?= htmlspecialchars($t['services_intro'], ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
</section>

<section class="section">
    <div class="container service-list">
        <article class="service-item reveal">
            <h2><?= htmlspecialchars($t['service_marble_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= htmlspecialchars($t['service_marble_long'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
        <article class="service-item reveal">
            <h2><?= htmlspecialchars($t['service_granite_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= htmlspecialchars($t['service_granite_long'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
        <article class="service-item reveal">
            <h2><?= htmlspecialchars($t['service_travertine_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= htmlspecialchars($t['service_travertine_long'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
        <article class="service-item reveal">
            <h2><?= htmlspecialchars($t['service_custom_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= htmlspecialchars($t['service_custom_long'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
    </div>
</section>