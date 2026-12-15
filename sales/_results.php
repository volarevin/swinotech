<?php require_once __DIR__ . '/../includes/auth.php';
require_login(); ?>
<div class="table-shell" id="sales-results" aria-busy="false" data-table-pagination data-table-page="0" data-overall-sales="<?= e(number_format($overallSales, 2, '.', '')) ?>" data-overall-sales-note="<?= e($overallSalesNote) ?>">
    <?php if ($dateRangeError !== null): ?>
        <div class="alert alert-danger m-3" role="alert"><?= e($dateRangeError) ?></div><?php endif; ?>
    <div class="table-responsive" id="sales-results-table" data-table-page-list>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sale</th>
                    <th>Buyer</th>
                    <th>Date</th>
                    <th>Pigs</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody><?php foreach ($sales as $sale): ?>
                    <tr data-table-page-item>
                        <td>#<?= e(sale_reference((int) $sale['sale_id'])) ?></td>
                        <td class="fw-bold"><?= e($sale['buyer_name']) ?></td>
                        <td><?= e($sale['sale_date']) ?></td>
                        <td><?= e($sale['pig_count']) ?></td>
                        <td>₱<?= number_format((float) $sale['total_amount'], 2) ?></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-secondary"
                                href="view.php?id=<?= (int) $sale['sale_id'] ?>">View receipt</a></td>
                    </tr><?php endforeach; ?><?php if (!$sales): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">No sales found.</td>
                    </tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <nav class="table-pagination" aria-label="Sales pages" data-table-page-controls hidden>
        <button class="btn btn-sm btn-outline-secondary table-page-button" type="button" data-table-page-step="-1" aria-controls="sales-results-table" aria-label="Previous sales" disabled>
            <i data-lucide="chevron-left" aria-hidden="true"></i><span>Previous</span>
        </button>
        <span class="table-pagination-status" data-table-page-status aria-live="polite" aria-atomic="true"></span>
        <button class="btn btn-sm btn-outline-secondary table-page-button" type="button" data-table-page-step="1" aria-controls="sales-results-table" aria-label="Next sales">
            <span>Next</span><i data-lucide="chevron-right" aria-hidden="true"></i>
        </button>
    </nav>
</div>