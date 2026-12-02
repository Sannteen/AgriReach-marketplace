</main>
<!-- Display the shared footer and links to the main website sections. -->
<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">

            <div class="col-lg-4">
                <a class="footer-logo" href="/index.php"><img src="/assets/img/logo.png" alt="AgriReach" class="brand-logo"></a>
                <p>Connecting Jamaican farmers with buyers, one harvest at a time.</p>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h4 class="h6 fw-bold">Explore</h4>
                <a href="/index.php">Home</a>
                <a href="/marketplace.php">Marketplace</a>
                <a href="/about.php">About</a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <h4 class="h6 fw-bold">Categories</h4>
                <a href="/marketplace.php?category=Vegetables">Vegetables</a>
                <a href="/marketplace.php?category=Fruits">Fruits</a>
                <a href="/marketplace.php?category=Ground+Provisions">Ground Provisions</a>
                <a href="/marketplace.php?category=Eggs">Eggs</a>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <h4 class="h6 fw-bold">Join AgriReach</h4>
                <a href="/register.php">Create Account</a>
                <a href="/login.php">Log In</a>
                <a href="/dashboard.php">Farmer Dashboard</a>
            </div>

        </div>
        <hr>
        <small>© <?= date('Y') ?> AgriReach Marketplace. CS334 academic project.</small>
    </div>
</footer>
<!-- Load Bootstrap interactions and our small custom JavaScript features. -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
</body>
</html>
