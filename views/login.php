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
                    <?php if (Relay::enabled()): ?>
                        <?php $nonce = Relay::challenge(); ?>
                        <input type="hidden" name="challenge" value="<?= $nonce ?>">
                        <input type="hidden" name="proof">
                        <div class="alert alert-warning" role="alert" id="verification-error" hidden></div>
                    <?php endif; ?>
                    <div <?= isset($nonce) ? 'data-cdata="' . $nonce . '"' : '' ?> class="cf-turnstile my-2" data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE) ?>" data-action="uiflow_login" data-size="flexible"></div>
                    <button class="btn btn-primary w-100" type="submit">Log in</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php if (Relay::enabled()): ?>
<script>
const form = document.querySelector('form');
form.addEventListener('submit', async event => {
    event.preventDefault();
    const button = form.querySelector('button');
    if (button.disabled) return;
    const error = document.getElementById('verification-error');
    const token = new FormData(form).get('cf-turnstile-response');
    if (!token) {
        error.hidden = false;
        error.textContent = 'Please complete verification before logging in.';
        return;
    }
    button.disabled = true;
    try {
        const reply = await fetch(<?= json_encode(RELAY_URL . '/login') ?>, {
            method: 'POST', headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({token}), credentials: 'omit', referrerPolicy: 'no-referrer',
            signal: AbortSignal.timeout(15000)
        });
        const result = await reply.json();
        if (!reply.ok || !result.proof) throw new Error();
        form.elements.proof.value = result.proof;
        form.submit();
    } catch {
        error.hidden = false;
        error.textContent = 'Verification failed. Refresh the page and try again.';
        button.disabled = false;
        window.turnstile?.reset();
    }
});
</script>
<?php endif; ?>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<?php require __DIR__ . '/footer.php'; ?>
