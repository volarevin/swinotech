<?php
declare(strict_types=1);

function dashboard_profile(PDO $pdo): array
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS farm_profile (
        profile_id TINYINT UNSIGNED NOT NULL,
        farm_name VARCHAR(150) NOT NULL,
        owner_name VARCHAR(150) NOT NULL,
        location VARCHAR(255) NOT NULL,
        heat_threshold DECIMAL(5,2) NOT NULL DEFAULT 32,
        due_soon_days TINYINT UNSIGNED NOT NULL DEFAULT 7,
        PRIMARY KEY (profile_id)
    ) ENGINE=InnoDB");
    $profile = $pdo->query('SELECT * FROM farm_profile WHERE profile_id = 1')->fetch();
    return $profile ?: [
        'farm_name' => 'Villa Verde Piggery', 'owner_name' => 'Maria Villanueva',
        'location' => 'Batangas, Philippines',
        'heat_threshold' => 32, 'due_soon_days' => 7,
    ];
}

function dashboard_stats(PDO $pdo): array
{
    $stats = ['total_active' => 0, 'boar' => 0, 'fattener' => 0, 'sow' => 0, 'piglet' => 0, 'sales_month' => 0.0, 'sales_previous' => 0.0];
    $stats['total_active'] = (int) $pdo->query("SELECT COUNT(*) FROM pigs WHERE status = 'active'")->fetchColumn();
    foreach ($pdo->query("SELECT category, COUNT(*) total FROM pigs WHERE status = 'active' GROUP BY category") as $row) $stats[$row['category']] = (int) $row['total'];
    $stats['sales_month'] = (float) $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales WHERE YEAR(sale_date)=YEAR(CURDATE()) AND MONTH(sale_date)=MONTH(CURDATE())")->fetchColumn();
    $stats['sales_previous'] = (float) $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales WHERE YEAR(sale_date)=YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND MONTH(sale_date)=MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))")->fetchColumn();
    return $stats;
}
