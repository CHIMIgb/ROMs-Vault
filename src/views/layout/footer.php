<!-- views/layout/footer.php -->
        </main>
        <footer>
            <div class="footer-content">
                <p><?= t('footer.copyright', ['anio' => date('Y')]) ?></p>
            </div>
        </footer>
    </div>
    <script src="public/js/pixelicons.js" defer></script>
    <script src="public/js/rv-alerts.js" defer></script>
    <script src="public/js/rv-lang.js" defer></script>
    <?php if (!empty($esVistaAdmin)): ?>
    <script type="application/json" id="rv-data-page-loading"><?= json_encode(['text' => t('common.cargando')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <script src="public/js/views/admin/page-loading.js" defer></script>
    <?php endif; ?>
</body>
</html>
