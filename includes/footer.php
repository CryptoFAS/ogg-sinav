    </main>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <h3>EKOLSTONE</h3>
                <p><?= htmlspecialchars($t['footer_description'], ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="social-links">
                    <a href="#" aria-label="Instagram">In</a>
                    <a href="#" aria-label="LinkedIn">Li</a>
                    <a href="#" aria-label="Pinterest">Pi</a>
                </div>
            </div>
            
            <div class="footer-col">
                <h4><?= htmlspecialchars($t['footer_quick_links'], ENT_QUOTES, 'UTF-8'); ?></h4>
                <ul>
                    <li><a href="/index.php?page=about"><?= htmlspecialchars($t['nav_about'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <li><a href="/index.php?page=services"><?= htmlspecialchars($t['nav_services'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <li><a href="/index.php?page=gallery"><?= htmlspecialchars($t['nav_gallery'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <li><a href="/index.php?page=contact"><?= htmlspecialchars($t['nav_contact'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4><?= htmlspecialchars($t['footer_materials'] ?? 'Materials', ENT_QUOTES, 'UTF-8'); ?></h4>
                <ul>
                    <li><a href="#">Marble</a></li>
                    <li><a href="#">Granite</a></li>
                    <li><a href="#">Travertine</a></li>
                    <li><a href="#">Onyx</a></li>
                    <li><a href="#">Limestone</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4><?= htmlspecialchars($t['footer_contact'], ENT_QUOTES, 'UTF-8'); ?></h4>
                <p><strong>Atelier & Showroom</strong></p>
                <p>Maslak District, Buyukdere Avenue<br>No: 124, Sariyer / Istanbul</p>
                <p style="margin-top: 15px;">+90 212 555 00 00</p>
                <p>info@ekolstone.com</p>
            </div>
        </div>
        
        <div class="container footer-bottom">
            <p>&copy; <?= date('Y'); ?> Ekolstone. <?= htmlspecialchars($t['footer_rights'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p>Designed for Excellence</p>
        </div>
    </footer>
    <script src="/assets/js/main.js"></script>
</body>
</html>