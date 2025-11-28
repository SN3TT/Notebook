<?php
function getViewerContent($db, $page = 1, $sort = 'id', $order = 'asc') {
    $perPage = 10;
    $offset = ($page - 1) * $perPage;

    $valid_cols = ['id' => 'created_at', 'surname' => 'surname', 'birthdate' => 'birthdate'];
    $col = $valid_cols[$sort] ?? 'created_at';
    $order = ($order === 'desc') ? 'DESC' : 'ASC';

    $stmt = $db->prepare("SELECT COUNT(*) FROM contacts");
    $stmt->execute();
    $total = $stmt->fetchColumn();
    $pages = ceil($total / $perPage);

    $stmt = $db->prepare("SELECT * FROM contacts ORDER BY $col $order LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $html = '<table>';
    $html .= '<tr><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Пол</th><th>Д/Р</th><th>Телефон</th><th>Email</th></tr>';

    foreach ($contacts as $c) {
        $html .= "<tr>
            <td>{$c['surname']}</td>
            <td>{$c['name']}</td>
            <td>{$c['patronymic']}</td>
            <td>{$c['gender']}</td>
            <td>{$c['birthdate']}</td>
            <td>{$c['phone']}</td>
            <td>{$c['email']}</td>
        </tr>";
    }
    $html .= '</table>';

    // Пагинация
    if ($pages > 1) {
        $html .= '<div class="pagination">';
        for ($i = 1; $i <= $pages; $i++) {
            $class = ($i == $page) ? 'active' : '';
            $url = "index.php?mode=view&sort=$sort&page=$i";
            $html .= "<a href=\"$url\" class=\"$class\">$i</a>";
        }
        $html .= '</div>';
    }

    return $html;
}