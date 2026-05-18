<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

require_once 'db_config.php';

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'save':
        $body = json_decode(file_get_contents('php://input'), true);
        $name1       = trim($body['name1']       ?? '');
        $name2       = trim($body['name2']       ?? '');
        $result      = trim($body['result']      ?? '');
        $result_text = trim($body['result_text'] ?? '');
        $count       = intval($body['count']     ?? 0);

        if (!$name1 || !$name2 || !$result) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            break;
        }

        $allowed = ['F','L','A','M','E','S'];
        if (!in_array(strtoupper($result), $allowed)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid result']);
            break;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO flames_history (name1, name2, result, result_text, letter_count)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name1, $name2, strtoupper($result), $result_text, $count]);
        echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
        break;

    case 'history':
        $limit = max(1, min(100, intval($_GET['limit'] ?? 50)));
        $stmt  = $pdo->query(
            "SELECT id, name1, name2, result, result_text, letter_count,
                    DATE_FORMAT(created_at, '%d-%m-%Y %H:%i') AS date
             FROM flames_history ORDER BY created_at DESC LIMIT $limit"
        );
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'delete':
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM flames_history WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'deleted' => $stmt->rowCount()]);
        } else {
            $pdo->exec("DELETE FROM flames_history");
            echo json_encode(['success' => true, 'cleared' => true]);
        }
        break;

    case 'stats':
        $stmt = $pdo->query(
            "SELECT result, result_text, COUNT(*) AS cnt
             FROM flames_history GROUP BY result, result_text ORDER BY cnt DESC"
        );
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
}
?>
