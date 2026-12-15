<?php require_once __DIR__ . '/../includes/auth.php';
require_login(); ?>
<div class="table-shell" id="pig-results" aria-busy="false" data-table-pagination data-table-page="0">
    <div class="table-responsive" id="pig-results-table" data-table-page-list>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">Tag</th>
                    <th scope="col">Category</th>
                    <th scope="col">Weight</th>
                    <th scope="col">Pen</th>
                    <th scope="col">Status</th>
                    <th scope="col">Date of birth</th>
                    <th scope="col">Date added</th>
                    <th scope="col" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody><?php foreach ($pigs as $pig): ?>
                    <tr data-table-page-item>
                        <td class="fw-bold"><?= e($pig['tag_number']) ?></td>
                        <td><?= e(ucfirst($pig['category'])) ?></td>
                        <td><?= e($pig['weight']) ?> kg</td>
                        <td><?= e(pen_display_name($pig['pen_name'] === null ? null : (string) $pig['pen_name'], $pig['pen_label'] === null ? null : (string) $pig['pen_label'])) ?></td>
                        <td><span
                                class="chip chip-<?= $pig['status'] === 'active' ? 'success' : ($pig['status'] === 'dead' ? 'danger' : 'neutral') ?>"><?= e(ucfirst($pig['status'])) ?></span>
                        </td>
                        <td><?= e($pig['birth_date'] ?: '—') ?></td>
                        <td><?= e($pig['date_added']) ?></td>
                        <td class="text-center">
                            <?php
                            $pigId = (int) $pig['pig_id'];
                            $editDisabledReason = $pig['status'] === 'sold' ? 'Sold pigs cannot be edited.' : null;
                            $deleteReasons = [];
                            if ((int) ($pig['has_sale_records'] ?? 0) > 0) {
                                $deleteReasons[] = 'sales';
                            }
                            if ((int) ($pig['has_sow_records'] ?? 0) > 0) {
                                $deleteReasons[] = 'sow records';
                            }
                            $deleteDisabledReason = $deleteReasons
                                ? 'Cannot delete this pig because it is linked to ' . implode(' and ', $deleteReasons) . '.'
                                : null;
                            ?>
                            <div class="table-actions pig-table-actions">
                                <?php if ($editDisabledReason !== null): ?>
                                    <span class="pig-action-tooltip" title="<?= e($editDisabledReason) ?>">
                                        <button class="btn btn-outline-secondary action-edit pig-action-disabled" type="button" aria-disabled="true" aria-describedby="pig-edit-reason-<?= $pigId ?>"><i data-lucide="pencil" aria-hidden="true"></i><span>Edit</span></button>
                                    </span>
                                    <span class="visually-hidden" id="pig-edit-reason-<?= $pigId ?>"><?= e($editDisabledReason) ?></span>
                                <?php else: ?>
                                    <a class="btn btn-outline-secondary action-edit"
                                        href="edit.php?id=<?= $pigId ?>&amp;return_query=<?= e(rawurlencode($inventoryReturnQuery)) ?>"><i
                                            data-lucide="pencil" aria-hidden="true"></i><span>Edit</span></a>
                                <?php endif; ?>
                                <?php if ($deleteDisabledReason !== null): ?>
                                    <span class="pig-action-tooltip" title="<?= e($deleteDisabledReason) ?>">
                                        <button class="btn btn-danger action-delete pig-action-disabled" type="button" aria-disabled="true" aria-describedby="pig-delete-reason-<?= $pigId ?>"><i data-lucide="trash-2" aria-hidden="true"></i><span>Delete</span></button>
                                    </span>
                                    <span class="visually-hidden" id="pig-delete-reason-<?= $pigId ?>"><?= e($deleteDisabledReason) ?></span>
                                <?php else: ?>
                                    <form method="post" action="delete.php"><input type="hidden" name="csrf_token"
                                            value="<?= e(csrf_token()) ?>"><input type="hidden" name="pig_id"
                                            value="<?= $pigId ?>"><input type="hidden" name="return_query"
                                            value="<?= e($inventoryReturnQuery) ?>"><button class="btn btn-danger action-delete"
                                            type="submit"
                                            data-confirm-dialog="Permanently delete <?= e($pig['tag_number']) ?>? This cannot be undone. Pigs linked to sales or sow records cannot be deleted."
                                            data-confirm-action="Delete permanently"><i data-lucide="trash-2"
                                                aria-hidden="true"></i><span>Delete</span></button></form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr><?php endforeach; ?><?php if (!$pigs): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">No pigs match these filters.</td>
                    </tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <nav class="table-pagination pig-inventory-pagination" aria-label="Pig inventory pages" data-table-page-controls hidden>
        <button class="btn btn-sm btn-outline-secondary table-page-button" type="button" data-table-page-step="-1" aria-controls="pig-results-table" aria-label="Previous pigs" disabled>
            <i data-lucide="chevron-left" aria-hidden="true"></i><span>Previous</span>
        </button>
        <span class="table-pagination-status" data-table-page-status aria-live="polite" aria-atomic="true"></span>
        <button class="btn btn-sm btn-outline-secondary table-page-button" type="button" data-table-page-step="1" aria-controls="pig-results-table" aria-label="Next pigs">
            <span>Next</span><i data-lucide="chevron-right" aria-hidden="true"></i>
        </button>
    </nav>
</div>