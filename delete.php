<?php
function showDeleteList($db, $selected_id = null) {
    $stmt = $db->query("SELECT id, surname, SUBSTR(name,1,1) as n, SUBSTR(patronymic,1,1) as p FROM contacts ORDER BY surname, name");
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $html = '<div class="edit-list">';
    foreach ($contacts as $c) {
        $initials = trim($c['n'] . ($c['p'] ? '.' . $c['p'] . '.' : '.'));
        $text = $c['surname'] . ' ' . $initials;
        $class = ($c['id'] == $selected_id) ? 'selected' : '';
        $html .= "<a href=\"index.php?mode=delete&id={$c['id']}&confirm=1\" class=\"$class\">$text</a>";
    }
    $html .= '</div>';
    return $html;
}

function handleDelete($db, $id) {
    $stmt = $db->prepare("SELECT surname FROM contacts WHERE id = ?");
    $stmt->execute([$id]);
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($contact) {
        $stmt = $db->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->execute([$id]);
        return "<p class=\"msg-success\">Запись с фамилией {$contact['surname']} удалена</p>" . showDeleteList($db);
    }
    return '<p class="msg-error">Запись не найдена</p>';
}