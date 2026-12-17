<?php
if ($_SESSION["windowsize"] > 500) {
    $css .= '
    .archive-title {
  font-size: 30px;
}
  ';
} else {
    $css .= '
.archive-title {
  font-size: ' . ($_SESSION["windowsize"] / 17) . 'px;
}
    ';
}
