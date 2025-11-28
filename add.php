<?php
function handleAddForm($db) {
    $message = '';

    if ($_POST) {
        $data = [
            'surname' => trim($_POST['surname'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'patronymic' => trim($_POST['patronymic'] ?? ''),
            'gender' => $_POST['gender'] ?? '',
            'birthdate' => $_POST['birthdate'] ?? '',
            'phone' => trim($_POST['phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'comment' => trim($_POST['comment'] ?? '')
        ];

        if ($data['surname'] && $data['name']) {
            $stmt = $db->prepare("INSERT INTO contacts 
                (surname, name, patronymic, gender, birthdate, phone, address, email, comment)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute(array_values($data));
            $message = $success
                ? '<p class="msg-success">Запись добавлена</p>'
                : '<p class="msg-error">Ошибка: запись не добавлена</p>';
        } else {
            $message = '<p class="msg-error">Ошибка: заполните фамилию и имя</p>';
        }
    }

    $html = $message . '<form method="post">
        <label>Фамилия* <input name="surname" required value="' . htmlspecialchars($data['surname'] ?? '') . '"></label>
        <label>Имя* <input name="name" required value="' . htmlspecialchars($data['name'] ?? '') . '"></label>
        <label>Отчество <input name="patronymic" value="' . htmlspecialchars($data['patronymic'] ?? '') . '"></label>
        <label>Пол 
            <select name="gender">
                <option value="">—</option>
                <option value="М"' . (($data['gender'] ?? '') == 'М' ? ' selected' : '') . '>М</option>
                <option value="Ж"' . (($data['gender'] ?? '') == 'Ж' ? ' selected' : '') . '>Ж</option>
            </select>
        </label>
        <label>Дата рождения <input type="date" name="birthdate" value="' . ($data['birthdate'] ?? '') . '"></label>
        <label>Телефон <input name="phone" value="' . htmlspecialchars($data['phone'] ?? '') . '"></label>
        <label>Адрес <textarea name="address">' . htmlspecialchars($data['address'] ?? '') . '</textarea></label>
        <label>E-mail <input type="email" name="email" value="' . htmlspecialchars($data['email'] ?? '') . '"></label>
        <label>Комментарий <textarea name="comment">' . htmlspecialchars($data['comment'] ?? '') . '</textarea></label>
        <button type="submit">Добавить</button>
    </form>';

    return $html;
}