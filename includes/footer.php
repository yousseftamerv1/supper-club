<footer id="site-footer" class="text-center py-4">
    <p class="mb-0">&copy; 2027 The Wandering Table. A different dinner every two weeks.</p>
    <?php if (!isset($_SESSION["admin_logged_in"])) { ?>
        <p class="mb-0 small"><a class="link-light" href="<?= $base ?>admin/login.php">Staff login</a></p>
    <?php } ?>
</footer>

<!-- Bootstrap JavaScript (needed for the mobile navbar button) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Our own JavaScript -->
<script src="<?= $base ?>js/main.js"></script>
</body>
</html>
