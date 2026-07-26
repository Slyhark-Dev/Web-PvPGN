</main>

        <!-- Footer -->
        <footer class="main-footer">
            <div class="footer-row">

                <!-- Redes Sociales izquierda -->
                <div class="footer-social">
                    <a href="#" class="footer-social-link" aria-label="Discord"><i class="fab fa-discord"></i></a>
                    <a href="#" class="footer-social-link" aria-label="Twitch"><i class="fab fa-twitch"></i></a>
                    <a href="#" class="footer-social-link" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="footer-social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="footer-social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>

                <!-- Links centro + copyright -->
                <div class="footer-center">
                    <div class="footer-links">
                        <a href="<?php echo $homepage; ?>" class="footer-link">Home</a>
                        <a href="<?php echo $homepage; ?>W3XP_solo_entry" class="footer-link">Ladders</a>
                        <a href="<?php echo $homepage; ?>about" class="footer-link">About</a>
                        <a href="<?php echo $homepage; ?>downloads" class="footer-link">Downloads</a>
                    </div>
                    <p class="footer-copyright">
                        &copy; <?php echo date('Y'); ?> PvPGN Stats System v<?php echo $stats_version; ?>
                    </p>
                </div>

                <!-- PEGI derecha -->
                <div class="footer-pegi">
                    <img src="<?php echo $base_path; ?>assets/bnet/images/main/PEGI-16-white-NW_all.svg" 
                         alt="PEGI 16" 
                         class="footer-pegi-img">
                </div>

            </div>
        </footer>

    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- JavaScript para menú hamburguesa -->
    <script src="<?php echo $base_path; ?>assets/js/menu.js"></script>
</body>
</html>
