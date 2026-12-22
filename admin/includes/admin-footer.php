<?php
/**
 * Admin Footer + Scripts
 * Location: admin/includes/admin-footer.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}
?>

        </div><!-- /.admin-content -->

    </div><!-- /.admin-main -->

</div><!-- /.admin-wrapper -->

<script>
(function () {
    var toggle = document.getElementById('adminMobileToggle');
    var sidebar = document.getElementById('adminSidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
        document.addEventListener('click', function (e) {
            if (window.innerWidth <= 900) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
    }
})();
</script>

<!-- Magnetic Mouse Effect (admin) -->
<script src="<?= SITE_URL ?>/assets/js/magnetic-master.js?v=<?= @filemtime(__DIR__ . '/../../assets/js/magnetic-master.js') ?>" defer></script>

</body>
</html>