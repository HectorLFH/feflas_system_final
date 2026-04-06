<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <strong>FEFLAS</strong><br>
            Frente Estudiantil Flavio Suero
            <p class="footer-text">
                UASD Recinto Santiago · La Barranquita · Edificio II, Pasillo Central
            </p>
        </div>

        <div>
            <strong>Contacto</strong>
            <p class="footer-text">
                829-299-3076<br>
                feflasuasdsantiago07@gmail.com
            </p>
        </div>

        <div>
            <strong>Síguenos</strong>
            <div class="social-links">
                <a href="https://www.facebook.com/profile.php?id=61575412700533" target="_blank" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://www.instagram.com/feflasuasdsantiago/" target="_blank" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://www.youtube.com/channel/UCKfsmjVl8VhSircPW6PoZng" target="_blank" aria-label="YouTube">
                    <i class="fa-brands fa-youtube"></i>
                </a>
                <a href="https://www.tiktok.com/@feflasuasdsantiago" target="_blank" aria-label="TikTok">
                    <i class="fa-brands fa-tiktok"></i>
                </a>
                <a href="https://wa.me/qr/UUZZ3RFNH7XVP1" target="_blank" aria-label="WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </div>
    
    

    <div class="container footer-bottom">
        <p>© <?= date('Y') ?> FEFLAS. Todos los derechos reservados.</p>

        <div class="footer-links">
            <a href="<?= e(url('terminos.php')) ?>">Términos y condiciones</a>
            <span>|</span>
            <span>Desarrollado por <strong>H&amp;A FullStack Developer</strong></span>
        </div>
    </div>

   <div class="footer-developer-cta">
  <a href="<?= e(url('developer.php')) ?>" class="footer-dev-btn">
    H&A FullStack Developer
  </a>
</div>


</footer>

<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>