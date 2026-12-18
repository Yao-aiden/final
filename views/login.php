<?php require __DIR__ . '/header.php'; ?>
<main class="col bg-light d-flex align-items-center justify-content-center py-5">
    <div class="col-11 col-sm-8 col-md-6 col-lg-5 col-xl-4 col-xxl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <img src="<?= BASE_URL ?>images/uiflow-logo-black.png" width="56" height="56" alt="Uiflow">
                <h1 class="h3 mt-3">Uiflow staff login</h1>
                <p class="text-secondary">Sign in to manage your orders.</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="<?= BASE_URL ?>authcontroller/login" method="post">
                    <label class="form-label" for="staff_num">Staff ID</label>
                    <input class="form-control mb-3" id="staff_num" name="staff_num" autocomplete="username" value="<?= htmlspecialchars($id) ?>" required>
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control mb-3" type="password" id="password" name="password" autocomplete="current-password" required>
                    <?php if (LOCAL_TEST): ?>
                        <small class="text-secondary">Local demo · Turnstile test mode</small>
                    <?php endif; ?>
                    <div class="cf-turnstile my-2" data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE) ?>" data-action="uiflow_login" data-size="flexible"></div>
                    <button class="btn btn-primary w-100" type="submit">Log in</button>
                </form>
            </div>
        </div>
    </div>
</main>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<?php require __DIR__ . '/footer.php'; ?>
