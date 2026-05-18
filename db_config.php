<?php
$cfg = json_decode(file_get_contents(__DIR__ . '/config.json'), true);

try {
    $pdo = new PDO(
        'mysql:host='.$cfg['db_host'].';dbname='.$cfg['db_name'].';charset=utf8',
        $cfg['db_user'],
        $cfg['db_pass']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS `flames_history` (
        `id`           INT AUTO_INCREMENT PRIMARY KEY,
        `name1`        VARCHAR(100) NOT NULL,
        `name2`        VARCHAR(100) NOT NULL,
        `result`       CHAR(1)      NOT NULL,
        `result_text`  VARCHAR(30)  NOT NULL,
        `letter_count` INT          NOT NULL DEFAULT 0,
        `created_at`   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'DB connection failed']);
    exit;
}
?>
