<div class="module-intro-card audit-key"><span class="module-intro-icon"><i data-lucide="route"
            aria-hidden="true"></i></span>
    <div><strong>Change history</strong><span>Updates show the previous and resulting values when available.</span>
    </div>
</div>
<section class="card audit-table-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0" id="audit-logs-table">
        <thead>
            <tr>
                <th><span class="visually-hidden">Select</span></th>
                <th>When</th>
                <th>Actor</th>
                <th>Role</th>
                <th>Action</th>
                <th>Change</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$logs): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No audit entries found.</td>
                </tr>
            <?php else:
                foreach ($logs as $log):
                    $changeBeforeValue = $log['before_value'];
                    $changeAfterValue = $log['after_value'];
                    if ($changeBeforeValue === null && preg_match(
                        '/^Transferred \d+ pigs? from (.+) to (Pen \d+(?: · .*)?)$/u',
                        $log['action_description'],
                        $transferMatch
                    )) {
                        $sourceSnapshot = ['Pen' => trim($transferMatch[1])];
                        $destinationSnapshot = ['Pen' => trim($transferMatch[2])];
                        if ($changeAfterValue !== null && $changeAfterValue !== '') {
                            $sourceSnapshot['Pigs'] = $changeAfterValue;
                            $destinationSnapshot['Pigs'] = $changeAfterValue;
                        }
                        $changeBeforeValue = audit_snapshot($sourceSnapshot);
                        $changeAfterValue = audit_snapshot($destinationSnapshot);
                    } elseif (
                        $changeBeforeValue === null
                        && preg_match('/^(Archived|Reactivated) /u', $log['action_description'], $statusMatch)
                    ) {
                        $wasActive = $statusMatch[1] === 'Archived';
                        $changeBeforeValue = audit_snapshot(['Status' => $wasActive ? 'Active' : 'Archived']);
                        $changeAfterValue = audit_snapshot(['Status' => $wasActive ? 'Archived' : 'Active']);
                    }
                    $isDeletionAction = preg_match('/^(?:Permanently deleted|Deleted)\b/i', $log['action_description']) === 1;
                    ?>
                    <tr>
                        <td><input type="checkbox" name="log_ids[]" value="<?= (int) $log['log_id'] ?>"
                                data-select-item="audit-log" aria-label="Select audit log <?= (int) $log['log_id'] ?>"></td>
                        <td><span class="muted-with-icon"><i data-lucide="clock-3"
                                    aria-hidden="true"></i><?= e(date('M d, Y g:i A', strtotime($log['created_at']))) ?></span>
                        </td>
                        <td>
                            <div class="identity-cell"><span class="table-icon"><i data-lucide="user-round"
                                        aria-hidden="true"></i></span><strong><?= e($log['username']) ?></strong></div>
                        </td>
                        <td><span class="role-badge role-<?= e($log['role']) ?>"><i
                                    data-lucide="<?= $log['role'] === 'admin' ? 'shield-check' : 'user-round' ?>"
                                    aria-hidden="true"></i><?= e(ucfirst($log['role'])) ?></span></td>
                        <td><?= e($log['action_description']) ?></td>
                        <td><?php if (!$isDeletionAction && ($changeBeforeValue !== null || $changeAfterValue !== null)): ?><button
                                    class="btn btn-sm btn-outline-secondary change-button" type="button" data-change-dialog
                                    data-change-action="<?= e($log['action_description']) ?>"
                                    data-change-before="<?= e($changeBeforeValue ?? 'Not available') ?>"
                                    data-change-after="<?= e($changeAfterValue ?? 'Not available') ?>"><i
                                        data-lucide="git-compare-arrows" aria-hidden="true"></i>View
                                    change</button><?php else: ?><span class="not-applicable"><i data-lucide="minus-circle"
                                        aria-hidden="true"></i>Not applicable</span><?php endif; ?></td>
                    </tr><?php endforeach; endif; ?>
        </tbody>
        </table>
    </div>
    <nav class="table-pagination audit-pagination" aria-label="Audit log pages">
        <?php if ($page > 1): ?>
            <a class="btn btn-sm btn-outline-secondary table-page-button" href="<?= e($auditPageUrl($page - 1)) ?>" aria-controls="audit-logs-table" aria-label="Previous audit logs" data-audit-page>
                <i data-lucide="chevron-left" aria-hidden="true"></i><span>Previous</span>
            </a>
        <?php else: ?>
            <span class="btn btn-sm btn-outline-secondary table-page-button disabled" aria-disabled="true">
                <i data-lucide="chevron-left" aria-hidden="true"></i><span>Previous</span>
            </span>
        <?php endif; ?>
        <span class="table-pagination-status" role="status" aria-live="polite" aria-atomic="true" tabindex="-1">Showing <?= $firstLogNumber ?>–<?= $lastLogNumber ?> of <?= number_format($totalLogs) ?></span>
        <?php if ($page < $pageCount): ?>
            <a class="btn btn-sm btn-outline-secondary table-page-button" href="<?= e($auditPageUrl($page + 1)) ?>" aria-controls="audit-logs-table" aria-label="Next audit logs" data-audit-page>
                <span>Next</span><i data-lucide="chevron-right" aria-hidden="true"></i>
            </a>
        <?php else: ?>
            <span class="btn btn-sm btn-outline-secondary table-page-button disabled" aria-disabled="true">
                <span>Next</span><i data-lucide="chevron-right" aria-hidden="true"></i>
            </span>
        <?php endif; ?>
    </nav>
</section>