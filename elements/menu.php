<?php
//公開時に変更忘れず
$script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$is_subpage = basename($script_dir) !== basename(realpath(__DIR__ . '/..'));
$link_prefix = $is_subpage ? '../' : './';

$menu_list = [
    ["TOP", $link_prefix . "index.php", "l_top()"],
    ["車両紹介（準備中）", "", "l_aboutn()"],
    ["ジオラマワークショップ（準備中）", "", "l_vehicles()"],
    ["アーカイブ", $link_prefix . "archive/index.php", "l_archive()"]
];

if (count($menu_list) == 4) {
    $menu_show = '
  <div class="menub">
        <div class="menu1">
            <button class="t_menu" onclick="' . $menu_list[0][2] . '">' . $menu_list[0][0] . '</button>
            <button class="t_menu" onclick="' . $menu_list[1][2] . '">' . $menu_list[1][0] . '</button>
        </div>

        <div class="menu2">
            <button class="t_menu" onclick="' . $menu_list[2][2] . '">' . $menu_list[2][0] . '</button>
            <button class="t_menu" onclick="' . $menu_list[3][2] . '">' . $menu_list[3][0] . '</button>
        </div>
    </div>
    ';
    $menu_js = '
        function ' . $menu_list[0][2] . ' {
            //alert("' . $menu_list[0][0] . '");
            window.location.href = "' . $menu_list[0][1] . '";
        }

        function ' . $menu_list[1][2] . ' {
            //alert("近日公開");
            window.location.href = "' . $menu_list[1][1] . '";
        }

        function ' . $menu_list[2][2] . ' {
            //alert("近日公開");
            window.location.href = "' . $menu_list[2][1] . '";
        }

        function ' . $menu_list[3][2] . ' {
            //alert("' . $menu_list[3][0] . '");
            window.location.href = "' . $menu_list[3][1] . '";
        }
    ';
} else if (count($menu_list) == 6) {
    $menu_show = '
  <div class="menub">
        <div class="menu1">
            <button class="t_menu">' . $menu_list[0][0] . '</button>
            <button class="t_menu">' . $menu_list[1][0] . '</button>
            <button class="t_menu">' . $menu_list[2][0] . '</button>
        </div>

        <div class="menu2">
            <button class="t_menu">' . $menu_list[3][0] . '</button>
            <button class="t_menu">' . $menu_list[4][0] . '</button>
            <button class="t_menu">' . $menu_list[5][0] . '</button>
        </div>
    </div>
    ';
}
