<section class="page-hero" style="--bg:url('https://images.unsplash.com/photo-1493666438817-866a91353ca9?auto=format&fit=crop&w=1800&q=80');">
    <div class="hero-layer"></div>
    <div class="container reveal">
        <p class="eyebrow"><?= htmlspecialchars($t['gallery_eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
        <h1><?= htmlspecialchars($t['gallery_title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="lead"><?= htmlspecialchars($t['gallery_intro'], ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
</section>

<section class="section">
    <div class="container gallery-grid">
        <figure class="reveal"><img src="https://images.unsplash.com/photo-1615874959474-d609969a20ed?auto=format&fit=crop&w=900&q=80" alt="Project 1"><figcaption><?= htmlspecialchars($t['gallery_item_1'], ENT_QUOTES, 'UTF-8'); ?></figcaption></figure>
        <figure class="reveal"><img src="https://images.unsplash.com/photo-1615529328331-f8917597711f?auto=format&fit=crop&w=900&q=80" alt="Project 2"><figcaption><?= htmlspecialchars($t['gallery_item_2'], ENT_QUOTES, 'UTF-8'); ?></figcaption></figure>
        <figure class="reveal"><img src="https://images.unsplash.com/photo-1595514535215-8b8f4a8ce8a9?auto=format&fit=crop&w=900&q=80" alt="Project 3"><figcaption><?= htmlspecialchars($t['gallery_item_3'], ENT_QUOTES, 'UTF-8'); ?></figcaption></figure>
        <figure class="reveal"><img src="https://images.unsplash.com/photo-1618220179428-22790b461013?auto=format&fit=crop&w=900&q=80" alt="Project 4"><figcaption><?= htmlspecialchars($t['gallery_item_4'], ENT_QUOTES, 'UTF-8'); ?></figcaption></figure>
        <figure class="reveal"><img src="https://images.unsplash.com/photo-1616486029423-aaa4789e8c9a?auto=format&fit=crop&w=900&q=80" alt="Project 5"><figcaption><?= htmlspecialchars($t['gallery_item_5'], ENT_QUOTES, 'UTF-8'); ?></figcaption></figure>
        <figure class="reveal"><img src="https://images.unsplash.com/photo-1560448204-603b3fc33ddc?auto=format&fit=crop&w=900&q=80" alt="Project 6"><figcaption><?= htmlspecialchars($t['gallery_item_6'], ENT_QUOTES, 'UTF-8'); ?></figcaption></figure>
    </div>
</section>