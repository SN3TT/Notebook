<?php
function getMenu($active = 'view', $sort = 'id') {
    $modes = [
        'view' => 'Просмотр',
        'add' => 'Добавление записи',
        'edit' => 'Редактирование записи',
        'delete' => 'Удаление записи'
    ];

    $sorts = [
        'id' => 'По порядку добавления',
        'surname' => 'По фамилии',
        'birthdate' => 'По дате рождения'
    ];

    $html = '<div class="menu">';
    foreach ($modes as $key => $label) {
        $class = ($active === $key) ? 'active' : '';
        $html .= "<a href=\"index.php?mode=$key\" class=\"$class\">$label</a>";
    }

    if ($active === 'view') {
        $html .= '<br>';
        foreach ($sorts as $skey => $slabel) {
            $class = ($sort === $skey) ? 'active sub' : 'sub';
            $url = "index.php?mode=view&sort=$skey";
            $html .= "<a href=\"$url\" class=\"$class\">$slabel</a>";
        }
    }

    $html .= '</div>';
    return $html;
}