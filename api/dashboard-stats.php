<?php
require __DIR__.'/../includes/auth.php'; require_login(); require __DIR__.'/../includes/db.php'; header('Content-Type: application/json; charset=utf-8');
$result = [
    'total_active' => (int) $pdo->query("SELECT COUNT(*) FROM pigs WHERE status = 'active'")->fetchColumn(),
    'by_category' => ['boar' => 0, 'fattener' => 0, 'sow' => 0, 'piglet' => 0],
    'total_sales_this_month' => (float) $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM sales WHERE YEAR(sale_date) = YEAR(CURDATE()) AND MONTH(sale_date) = MONTH(CURDATE())")->fetchColumn(),
    'sows_due_soon' => (int) $pdo->query("SELECT COUNT(*) FROM sow_records WHERE status = 'pregnant' AND expected_farrowing_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)")->fetchColumn(),
];
foreach ($pdo->query("SELECT category, COUNT(*) total FROM pigs WHERE status = 'active' GROUP BY category") as $row) {
    $result['by_category'][$row['category']] = (int) $row['total'];
}
$result['active_piglets'] = $result['by_category']['piglet'];
echo json_encode($result);
