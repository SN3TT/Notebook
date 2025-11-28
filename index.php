<?php
require_once 'menu.php';
require_once 'viewer.php';
require_once 'add.php';
require_once 'edit.php';
require_once 'delete.php';

// Инициализация БД
function initDb() {
    $db = new PDO('sqlite:contacts.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("CREATE TABLE IF NOT EXISTS contacts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        surname TEXT,
        name TEXT,
        patronymic TEXT,
        gender TEXT,
        birthdate TEXT,
        phone TEXT,
        address TEXT,
        email TEXT,
        comment TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    return $db;
}

$db = initDb();

// Определяем текущий режим
$mode = $_GET['mode'] ?? 'view';
$page = max(1, (int)($_GET['page'] ?? 1));
$sort = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'asc';

$valid_sorts = ['id', 'surname', 'birthdate'];
if (!in_array($sort, $valid_sorts)) $sort = 'id';

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Записная книжка</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .menu { margin-bottom: 20px; }
        .menu a {
            display: inline-block; padding: 8px 16px; margin: 0 5px 5px 0;
            background: #007bff; color: white; text-decoration: none;
            border-radius: 4px; font-size: 16px;
        }
        .menu a.active { background: #dc3545; }
        .menu a.sub { font-size: 14px; padding: 6px 12px; }
        .pagination { margin: 15px 0; }
        .pagination a {
            padding: 5px 10px; margin: 0 3px; text-decoration: none; color: #007bff;
            border: 1px solid transparent;
        }
        .pagination a:hover { border: 2px solid #007bff; }
        .pagination a.active { font-weight: bold; color: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f8f9fa; }
        .msg-success { color: green; font-weight: bold; }
        .msg-error { color: red; font-weight: bold; }
        form { max-width: 600px; }
        label { display: block; margin: 8px 0 4px; }
        input, textarea, select { width: 100%; padding: 8px; margin-bottom: 10px; }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .edit-list a { display: block; padding: 5px; margin: 3px 0; color: #007bff; }
        .edit-list a.selected { font-weight: bold; border: 1px solid #007bff; background: #e7f3ff; }
    </style>
</head>
<body>

<?php echo getMenu($mode, $sort); ?>

<?php
switch ($mode) {
    case 'add':
        echo handleAddForm($db);
        break;
    case 'edit':
        $contact_id = $_GET['id'] ?? null;
        echo handleEditForm($db, $contact_id);
        break;
    case 'delete':
        $contact_id = $_GET['id'] ?? null;
        if ($contact_id && isset($_GET['confirm'])) {
            echo handleDelete($db, $contact_id);
        } else {
            echo showDeleteList($db, $contact_id);
        }
        break;
    case 'view':
    default:
        echo getViewerContent($db, $page, $sort, $order);
        break;
}
?>

</body>
</html>