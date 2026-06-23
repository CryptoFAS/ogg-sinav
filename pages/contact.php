<section class="page-hero" style="--bg:url('https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=1800&q=80');">
    <div class="hero-layer"></div>
    <div class="container reveal">
        <p class="eyebrow"><?= htmlspecialchars($t['contact_eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
        <h1><?= htmlspecialchars($t['contact_title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="lead"><?= htmlspecialchars($t['contact_intro'], ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
</section>

<section class="section dark">
    <div class="container contact-grid">
        <div class="reveal">
            <h2><?= htmlspecialchars($t['contact_office_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= htmlspecialchars($t['contact_address'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p>+90 212 000 00 00</p>
            <p>info@ekolstone.com</p>
        </div>
        <form class="contact-form reveal" action="#" method="post">
            <label><?= htmlspecialchars($t['contact_form_name'], ENT_QUOTES, 'UTF-8'); ?>
                <input type="text" name="name" placeholder="<?= htmlspecialchars($t['contact_form_name'], ENT_QUOTES, 'UTF-8'); ?>">
            </label>
            <label><?= htmlspecialchars($t['contact_form_email'], ENT_QUOTES, 'UTF-8'); ?>
                <input type="email" name="email" placeholder="<?= htmlspecialchars($t['contact_form_email'], ENT_QUOTES, 'UTF-8'); ?>">
            </label>
            <label><?= htmlspecialchars($t['contact_form_message'], ENT_QUOTES, 'UTF-8'); ?>
                <textarea name="message" rows="5" placeholder="<?= htmlspecialchars($t['contact_form_message'], ENT_QUOTES, 'UTF-8'); ?>"></textarea>
            </label>
            <button type="button" class="btn btn-primary"><?= htmlspecialchars($t['contact_form_button'], ENT_QUOTES, 'UTF-8'); ?></button>
        </form>
    </div>
</section>