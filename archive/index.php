<?php
session_start();

include("../db/vehicles_connect.php");


$jump = "";
// session_start();
if (!isset($_SESSION["save"])) {
} else if (($_SESSION["save"]) == 1) {
}


$file_name = 'index.php';
include("../elements/windowsize_checker.php");
//echo "ブラウザの幅は" . $_SESSION["windowsize"];

//echo "ブラウザの幅は" . $_SESSION["windowsize"];

include("../elements/bulk_css.php");
include("archive.php");
include("../elements/header.php");
include("../elements/footer.php");

//メニュー
include("../elements/menu.php");

//セッション変数"text"が存在しないなら、0に設定
if (!isset($_SESSION["hnum"])) {
    $_SESSION["hnum"] = "0";
} else {
    include("../elements/header_move.php");
}

if ($_SESSION["size_turn"] == 1) {
    $_SESSION["hnum"] = "0";
}


?>
<!DOCTYPE html>
<html lang="ja">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アーカイブ | 鉄道模型で遊ぼう-遠軽鉄道趣味の会</title>
    <style>
        <?= $css ?>
    </style>
    <link rel="stylesheet" href="../bulk.css">
    <link rel="stylesheet" href="archive.css">
</head>

<body>
    <header class="header">

        <?= $header ?>

    </header>

    <?= $windowcheck ?>

    <div class="archive-title">
        アーカイブ
    </div>

    <div class="archive-list">
        <details class="archive-item">
            <summary>第一回（2024年）</summary>
            <div class="archive-content">
                <a href="https://engarumrhall.s322.xrea.com/event202403/">サイト</a>
                <img class="archive-poster" src="poster2024.png" alt="第一回（2024年）鉄道模型で遊ぼうのポスター" loading="lazy">
            </div>
        </details>
        <details class="archive-item">
            <summary>第二回（2025年）</summary>
            <div class="archive-content">
                <a href="https://engarumrhall.s322.xrea.com/event202503/">サイト</a>
                <img class="archive-poster" src="poster2025.png" alt="第二回（2025年）鉄道模型で遊ぼうのポスター" loading="lazy">
            </div>
        </details>
        <details class="archive-item">
            <summary>第三回（2026年）</summary>
            <div class="archive-content">
                <a href="https://engarumrhall.s322.xrea.com/event202603/index.php">サイト</a>
                <img class="archive-poster" src="poster2026.png" alt="第三回（2026年）鉄道模型で遊ぼうのポスター" loading="lazy">
            </div>
        </details>
    </div>


    <?= $footer ?>

    <div style="height: 100px"></div>


    <?= $menu_show ?>
    <script>
        // クリックイベントを設定
        function handleClick(hnum) {
            // 非同期リクエスト送信 (Ajax)
            fetch('../elements/process.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'hnum=' + encodeURIComponent(hnum)
                })
                .then(response => response.text())
                .then(data => {
                    //alert(data);
                    location.href = data;
                    //location.reload()

                });
        }

        <?= $menu_js ?>
    </script>

</body>

</html>