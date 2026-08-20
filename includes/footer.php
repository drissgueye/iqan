    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        <div class="logo-icon"><i class="fas fa-seedling"></i></div>
                        <div>
                            <span class="logo-name">IQAN Academy</span>
                            <span class="logo-sub">Jardin d'Enfants & Maternelle</span>
                        </div>
                    </div>
                    <p>Offrir une éducation de qualité, ancrée dans les valeurs sénégalaises, pour éveiller la curiosité et la créativité de chaque enfant.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="<?= SITE_URL ?>/about.php">À propos</a></li>
                        <li><a href="<?= SITE_URL ?>/programs.php">Nos programmes</a></li>
                        <li><a href="<?= SITE_URL ?>/gallery.php">Galerie photos</a></li>
                        <li><a href="<?= SITE_URL ?>/news.php">Actualités</a></li>
                        <li><a href="<?= SITE_URL ?>/admissions.php">Inscription</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Programmes</h4>
                    <ul>
                        <li><a href="<?= SITE_URL ?>/programs.php#creche">Crèche (0-2 ans)</a></li>
                        <li><a href="<?= SITE_URL ?>/programs.php#petite">Petite Section (3-4 ans)</a></li>
                        <li><a href="<?= SITE_URL ?>/programs.php#moyenne">Moyenne Section (4-5 ans)</a></li>
                        <li><a href="<?= SITE_URL ?>/programs.php#grande">Grande Section (5-6 ans)</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> <?= SITE_ADDRESS ?></li>
                        <li><i class="fas fa-phone"></i> <?= SITE_PHONE ?></li>
                        <li><i class="fas fa-envelope"></i> <?= SITE_EMAIL ?></li>
                        <li><i class="fas fa-clock"></i> Lun-Ven: 7h30 - 17h30</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> IQAN Academy. Tous droits réservés.</p>
                <p>Fait avec <i class="fas fa-heart"></i> au Sénégal</p>
            </div>
        </div>
    </footer>

    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
