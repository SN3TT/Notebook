<?php
function handleEditForm($db, $selected_id = null) {
    // Список контактов
    $stmt = $db->query("SELECT id, surname, name, patronymic FROM contacts ORDER BY surname, name");
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$selected_id && $contacts) {
        $selected_id = $contacts[0]['id'];
    }

    $contact = null;
    if ($selected_id) {
        $stmt = $db->prepare("SELECT * FROM contacts WHERE id = ?");
        $stmt->execute([$selected_id]);
        $contact = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $message = '';
    if ($_POST && $selected_id) {
        $data = [
            'surname' => trim($_POST['surname'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'patronymic' => trim($_POST['patronymic'] ?? ''),
            'gender' => $_POST['gender'] ?? '',
            'birthdate' => $_POST['birthdate'] ?? '',
            'phone' => trim($_POST['phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'comment' => trim($_POST['comment'] ?? ''),
            'id' => $selected_id
        ];

        if ($data['surname'] && $data['name']) {
            $sql = "UPDATE contacts SET surname=?, name=?, patronymic=?, gender=?, birthdate=?, phone=?, address=?, email=?, comment=? WHERE id=?";
            $stmt = $db->prepare($sql);
            $success = $stmt->execute(array_values($data));
            $message = $success
                ? '<p class="msg-success">Запись обновлена</p>'
                : '<p class="msg-error">Ошибка обновления</p>';
            // Перезагружаем данные
            $stmt = $db->prepare("SELECT * FROM contacts WHERE id = ?");
            $stmt->execute([$selected_id]);
            $contact = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    $html = '<div class="edit-list">';
    foreach ($contacts as $c) {
        $full = trim($c['surname'] . ' ' . $c['name'] . ' ' . $c['patronymic']);
        $class = ($c['id'] == $selected_id) ? 'selected' : '';
        $html .= "<a href=\"index.php?mode=edit&id={$c['id']}\" class=\"$class\">$full</a>";
    }
    $html .= '</div>';

    if ($contact) {
        $html .= $message . '<form method="post">
            <input type="hidden" name="id" value="' . $contact['id'] . '">
            <label>Фамилия* <input name="surname" required value="' . htmlspecialchars($contact['surname']) . '"></label>
            <label>Имя* <input name="name" required value="' . htmlspecialchars($contact['name']) . '"></label>
            <label>Отчество <input name="patronymic" value="' . htmlspecialchars($contact['patronymic']) . '"></label>
            <label>Пол 
                <select name="gender">
                    <option value="">—</option>
                    <option value="М"' . ($contact['gender'] == 'М' ? ' selected' : '') . '>М</option>
                    <option value="Ж"' . ($contact['gender'] == 'Ж' ? ' selected' : '') . '>Ж</option>
                </select>
            </label>
            <label>Дата рождения <input type="date" name="birthdate" value="' . $contact['birthdate'] . '"></label>
            <label>Телефон <input name="phone" value="' . htmlspecialchars($contact['phone']) . '"></label>
            <label>Адрес <textarea name="address">' . htmlspecialchars($contact['address']) . '</textarea></label>
            <label>E-mail <input type="email" name="email" value="' . htmlspecialchars($contact['email']) . '"></label>
            <label>Комментарий <textarea name="comment">' . htmlspecialchars($contact['comment']) . '</textarea></label>
            <button type="submit">Сохранить</button>
        </form>';
    }

    return $html;
}