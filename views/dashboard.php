<?php ob_start(); ?>
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h2 class="mb-1">Dashboard</h2>
            <p class="text-muted mb-0">Sales use the unit prices saved on invoices. Earlier orders use prices recorded at migration.</p>
        </div>
        <a class="btn btn-outline-primary" href="<?= BASE_URL ?>dashboardcontroller/index">
            <i class="bi bi-arrow-clockwise me-1"></i>Refresh orders
        </a>
    </div>
</div>

<?php if ($incomplete): ?>
    <div class="alert alert-warning">Some order lines are missing a date, quantity or product price and were excluded.</div>
<?php endif; ?>
<?php if ($relayHash): ?>
    <p id="analysis-status" role="status">Loading Gemini insights…</p>
<?php endif; ?>
<?php if ($notice): ?>
    <div class="alert alert-warning" role="alert"><?= htmlspecialchars($notice) ?></div>
<?php endif; ?>
<?php if (!$months): ?>
    <p class="alert alert-light">Add products to an order to see sales and product rankings.</p>
<?php else: ?>
<div class="row g-4">
    <div class="col-xl-6">
        <section class="card shadow-sm">
            <div class="card-body">
                <h3 class="h5"><i class="bi bi-graph-up text-primary me-2"></i>Monthly Sales Trend</h3>
                <p class="text-muted">Months with recorded sales</p>
                <div class="table-responsive">
                    <table class="table align-middle" id="monthlySales">
                        <thead><tr><th>Month</th><th class="text-end">Units</th><th class="text-end">Sales</th></tr></thead>
                        <tbody>
                        <?php foreach ($months as $month): ?>
                            <tr>
                                <td><?= htmlspecialchars($month['month']) ?></td>
                                <td class="text-end"><?= number_format($month['units']) ?></td>
                                <td class="text-end">$<?= number_format($month['cents'] / 100, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (count($months) === 1): ?>
                    <p class="small text-secondary">Only one month is available. A trend needs at least two months.</p>
                <?php endif; ?>
                <?php if ($relayHash): ?>
                    <div class="alert alert-info" hidden><strong>Gemini · Monthly sales</strong>
                        <p class="mb-0" id="ai-monthly"></p>
                    </div>
                <?php elseif ($insights): ?>
                    <div class="bg-light rounded p-3">
                        <h4 class="h6 text-primary">Gemini analysis</h4>
                        <p class="mb-0"><?= htmlspecialchars($insights['monthly']) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
    <div class="col-xl-6">
        <section class="card shadow-sm">
            <div class="card-body">
                <h3 class="h5"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Best-Selling Products</h3>
                <p class="text-muted">Ranked by total units sold across all recorded months</p>
                <?php if ($relayHash): ?>
                    <div class="alert alert-info" hidden><strong>Gemini · Best sellers</strong>
                        <p class="mb-0" id="ai-products"></p>
                    </div>
                <?php elseif ($insights): ?>
                    <div class="bg-light rounded p-3 mb-3">
                        <h4 class="h6 text-primary">Gemini analysis</h4>
                        <p class="mb-0"><?= htmlspecialchars($insights['products']) ?></p>
                    </div>
                <?php endif; ?>
                <div class="table-responsive">
                    <table class="table align-middle" id="bestSellers">
                        <thead><tr><th>ID</th><th>Product</th><th class="text-end">Units</th></tr></thead>
                        <tbody>
                        <?php foreach ($products as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['id']) ?></td>
                                <td>
                                    <?= htmlspecialchars($item['name']) ?>
                                    <div class="progress mt-1" style="height: 5px" aria-hidden="true">
                                        <div class="progress-bar" style="width: <?= 100 * $item['units'] / max(1, $products[0]['units']) ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-end"><?= number_format($item['units']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
<?php endif; ?>
<?php if ($relayHash): ?>
<script>
(async () => {
    const status = document.getElementById('analysis-status');
    try {
        const signed = await fetch(location.pathname, {
            method: 'POST', headers: {'X-Uiflow': 'sales'},
            body: new URLSearchParams({time: Math.floor(Date.now()/1000)})
        });
        if (!signed.ok) throw new Error();
        const reply = await fetch(<?= json_encode(RELAY_URL . '/sales') ?>, {
            method: 'POST', headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(await signed.json()), credentials: 'omit',
            referrerPolicy: 'no-referrer', signal: AbortSignal.timeout(35000)
        });
        if (reply.status === 429) {
            status.textContent = 'Gemini quota reached. Try again later.';
            return;
        }
        if (!reply.ok) throw new Error();
        const checked = await fetch(location.pathname, {
            method: 'POST', headers: {'X-Uiflow': 'sales'},
            body: new URLSearchParams(await reply.json())
        });
        if (!checked.ok) throw new Error();
        const insights = await checked.json();
        for (const field of ['monthly','products']) {
            const el = document.getElementById('ai-' + field);
            el.textContent = insights[field];
            el.parentElement.hidden = false;
        }
        status.hidden = true;
    } catch {
        status.textContent = 'Gemini is unavailable. The tables show current order data.';
    }
})();
</script>
<?php endif; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
