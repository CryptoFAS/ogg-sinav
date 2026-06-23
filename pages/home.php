<?php
// Ekolstone Home Page Redesign - Premium White Theme
?>
<section class="hero-cinematic">
    <!-- Using a bright, sophisticated architectural marble background -->
    <div class="hero-bg" style="background-image:url('https://images.unsplash.com/photo-1541336032412-2048a678540d?auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="eyebrow reveal" style="transition-delay: 0.1s;"><?= htmlspecialchars($t['home_eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
        <h1 class="reveal" style="transition-delay: 0.3s;"><?= htmlspecialchars($t['home_title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="lead reveal" style="transition-delay: 0.5s;"><?= htmlspecialchars($t['home_subtitle'], ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="cta-row reveal" style="transition-delay: 0.7s;">
            <a class="btn btn-primary" href="/index.php?page=contact"><?= htmlspecialchars($t['home_cta_primary'], ENT_QUOTES, 'UTF-8'); ?></a>
            <a class="btn btn-ghost" href="/index.php?page=gallery"><?= htmlspecialchars($t['home_cta_secondary'], ENT_QUOTES, 'UTF-8'); ?></a>
        </div>
    </div>
</section>

<!-- Client Logos Section -->
<section class="section pt-0 pb-0">
    <div class="container">
        <div class="logo-strip reveal">
            <span>Foster & Partners</span>
            <span>Zaha Hadid Architects</span>
            <span>Gensler</span>
            <span>SOM</span>
            <span>HBA</span>
        </div>
    </div>
</section>

<section class="section editorial-section">
    <div class="container">
        <div class="editorial-grid reveal">
            <div class="editorial-text">
                <p class="eyebrow"><?= htmlspecialchars($t['home_intro_eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
                <h2><?= htmlspecialchars($t['home_intro_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p class="large-p"><?= htmlspecialchars($t['home_intro_text'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><?= htmlspecialchars($t['home_intro_text_secondary'] ?? 'With a legacy built on sourcing the world\'s most exquisite materials, we collaborate with leading architects and designers to manifest their visions into enduring realities.', ENT_QUOTES, 'UTF-8'); ?></p>
                
                <div class="metric-grid mt-4">
                    <div class="metric"><span>18+</span><p><?= htmlspecialchars($t['metric_experience'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                    <div class="metric"><span>320+</span><p><?= htmlspecialchars($t['metric_projects'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                    <div class="metric"><span>42</span><p><?= htmlspecialchars($t['metric_materials'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                    <div class="metric"><span>100%</span><p><?= htmlspecialchars($t['metric_bespoke'], ENT_QUOTES, 'UTF-8'); ?></p></div>
                </div>
            </div>
            <div class="editorial-image">
                <!-- A sophisticated, bright, detail-oriented marble image -->
                <img src="https://images.unsplash.com/photo-1600607688960-e095ff83135c?auto=format&fit=crop&w=1000&q=80" alt="Exquisite Marble Craftsmanship">
            </div>
        </div>
    </div>
</section>

<!-- Our Process Section -->
<section class="section soft">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <p class="eyebrow"><?= htmlspecialchars($t['process_eyebrow'] ?? 'Our Methodology', ENT_QUOTES, 'UTF-8'); ?></p>
            <h2><?= htmlspecialchars($t['process_title'] ?? 'The Journey of Stone', ENT_QUOTES, 'UTF-8'); ?></h2>
        </div>
        <div class="process-grid reveal">
            <div class="process-step">
                <span class="step-num">01</span>
                <h4><?= htmlspecialchars($t['process_1_title'] ?? 'Curation', ENT_QUOTES, 'UTF-8'); ?></h4>
                <p><?= htmlspecialchars($t['process_1_desc'] ?? 'Hand-selecting the finest blocks from exclusive quarries worldwide.', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="process-step">
                <span class="step-num">02</span>
                <h4><?= htmlspecialchars($t['process_2_title'] ?? 'Design', ENT_QUOTES, 'UTF-8'); ?></h4>
                <p><?= htmlspecialchars($t['process_2_desc'] ?? 'Collaborating with architects to map out veins and structure.', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="process-step">
                <span class="step-num">03</span>
                <h4><?= htmlspecialchars($t['process_3_title'] ?? 'Fabrication', ENT_QUOTES, 'UTF-8'); ?></h4>
                <p><?= htmlspecialchars($t['process_3_desc'] ?? 'Millimetric precision cutting using advanced Italian machinery.', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="process-step">
                <span class="step-num">04</span>
                <h4><?= htmlspecialchars($t['process_4_title'] ?? 'Installation', ENT_QUOTES, 'UTF-8'); ?></h4>
                <p><?= htmlspecialchars($t['process_4_desc'] ?? 'Flawless execution on-site by our master craftsmen.', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section showcase-section">
    <div class="container mb-5 reveal">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px;">
            <div>
                <p class="eyebrow"><?= htmlspecialchars($t['home_collections_eyebrow'] ?? 'Material Library', ENT_QUOTES, 'UTF-8'); ?></p>
                <h2 style="margin:0;"><?= htmlspecialchars($t['home_collections_title'] ?? 'Sourced from the Earth\'s Finest Quarries', ENT_QUOTES, 'UTF-8'); ?></h2>
            </div>
            <a href="/index.php?page=services" class="btn btn-ghost" style="border-color: var(--line);"><?= htmlspecialchars($t['home_collections_cta'] ?? 'Explore All Materials', ENT_QUOTES, 'UTF-8'); ?></a>
        </div>
    </div>
    
    <div class="collection-scroll container reveal" style="transition-delay: 0.2s;">
        <div class="collection-card">
            <!-- Calacatta Gold -->
            <div class="card-bg" style="background-image:url('https://images.unsplash.com/photo-1598464654950-71190bc2f10b?auto=format&fit=crop&w=800&q=80')"></div>
            <div class="card-content">
                <h3><?= htmlspecialchars($t['home_collections_calacatta'] ?? 'Calacatta Gold', ENT_QUOTES, 'UTF-8'); ?></h3>
            </div>
        </div>
        <div class="collection-card">
            <!-- Statuario -->
            <div class="card-bg" style="background-image:url('https://images.unsplash.com/photo-1522853198031-89791456a2bb?auto=format&fit=crop&w=800&q=80')"></div>
            <div class="card-content">
                <h3><?= htmlspecialchars($t['home_collections_statuario'] ?? 'Statuario Classico', ENT_QUOTES, 'UTF-8'); ?></h3>
            </div>
        </div>
        <div class="collection-card">
            <!-- Onyx -->
            <div class="card-bg" style="background-image:url('https://images.unsplash.com/photo-1541336032412-2048a678540d?auto=format&fit=crop&w=800&q=80')"></div>
            <div class="card-content">
                <h3><?= htmlspecialchars($t['home_collections_onyx'] ?? 'White Onyx', ENT_QUOTES, 'UTF-8'); ?></h3>
            </div>
        </div>
    </div>
</section>

<section class="section dark-bg">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <p class="eyebrow"><?= htmlspecialchars($t['home_services_eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
            <h2><?= htmlspecialchars($t['home_services_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
        </div>
        <div class="luxury-service-grid">
            <article class="service-block reveal" style="transition-delay: 0.1s; padding: 0;">
                <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1618221118493-9cfa1a1c00da?auto=format&fit=crop&w=800&q=80');"></div>
                <div class="service-content">
                    <span class="service-number">01</span>
                    <h3><?= htmlspecialchars($t['service_marble_title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?= htmlspecialchars($t['service_marble_desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </article>
            <article class="service-block reveal" style="transition-delay: 0.2s; padding: 0;">
                <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=800&q=80');"></div>
                <div class="service-content">
                    <span class="service-number">02</span>
                    <h3><?= htmlspecialchars($t['service_cladding_title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?= htmlspecialchars($t['service_cladding_desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </article>
            <article class="service-block reveal" style="transition-delay: 0.3s; padding: 0;">
                <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&q=80');"></div>
                <div class="service-content">
                    <span class="service-number">03</span>
                    <h3><?= htmlspecialchars($t['service_countertop_title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?= htmlspecialchars($t['service_countertop_desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="border-top: 1px solid var(--line);">
    <div class="container text-center reveal">
        <h2><?= htmlspecialchars($t['cta_section_title'] ?? 'Ready to elevate your next project?', ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="large-p mb-5"><?= htmlspecialchars($t['cta_section_desc'] ?? 'Schedule a private consultation at our atelier to review materials and discuss your vision.', ENT_QUOTES, 'UTF-8'); ?></p>
        <a href="/index.php?page=contact" class="btn btn-primary"><?= htmlspecialchars($t['cta_section_btn'] ?? 'Schedule a Consultation', ENT_QUOTES, 'UTF-8'); ?></a>
    </div>
</section>