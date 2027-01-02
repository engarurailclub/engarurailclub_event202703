<?php
//共通部CSS
$css = '
:root {
  --cosmos: #e75480;
  --fuji: #8b7bb8;
  --ezoyamazakura: #f2c4ce;
}

body {
  color: #21152f;
  background: var(--ezoyamazakura);
}

html {
  background: var(--ezoyamazakura);
}

header {
  align-items: center;
  padding: 0 20px;
  color: #fff;
  background: var(--cosmos);
}

.header1 {
  display: flex;
  justify-content: space-between;
}

.header1 .x-link {
  color: #fff;
}

.place_text {
  color: #000;
}

.place_text .title {
  color: #21152f;
}

h1,
h2,
h3,
.title,
.info_title,
.layout_title,
.ws_title,
.archive-title {
  color: var(--cosmos);
}

.scroll {
  background: #fff;
}

.scroll_content:not(:last-child) {
  border-bottom-color: var(--fuji);
}

.menub {
  background: var(--ezoyamazakura);
}

.menu1,
.menu2 {
  gap: 2px;
}

.menu1 + .menu2 {
  margin-top: 2px;
}

.t_menu,
button {
  background: var(--fuji);
  border: 1px solid var(--fuji);
  cursor: pointer;
}

.t_menu {
  color: #fff;
  border-color: var(--ezoyamazakura);
}

button {
  color: #21152f;
}

footer {
  color: #21152f;
  background: var(--fuji);
  border-top: 3px solid var(--fuji);
}
';
if ($_SESSION["windowsize"] > 500) {
  $css .= '
body{
    width: 500px;
    margin: 0 auto;
}

  
.menub {
  position: fixed;
  width: 500px;
  /* margin: 0 auto; */

  /* width: 70%;
        background: white; */
  bottom: 0px;
  /*自分が固定したい位置(例は上から0pxの位置)*/
  /* left: 0px; */
  /*自分が固定したい位置(例は左から10pxの位置)*/
}

.menu1 {
  display: flex;
  width: 100%;
}

.menu2 {
  display: flex;
  width: 100%;
}

.t_menu {
  width: 50%;
  height: 40px;
  /* background: blue; */
}

.logo {
  font-size: 30px;
  margin: 0 auto;
}

.info_title {
  position: relative;
  font-size: 29px;
  margin: 0 auto;
}

.layout_title {
  font-size: 28px;
  width:330px;
  margin: 0 auto;
}

.layout {
  line-height: 20px;
  width:330px;
  margin: 0 auto;
}

';
} else {
  $css .= '
body{
    width: 95%;
    margin: 0 auto;
}

.menub {
  position: fixed;
  width: 100%;
  /* width: 70%;
        background: white; */
  bottom: 0px;
  /*自分が固定したい位置(例は上から0pxの位置)*/
  left: 0px;
  /*自分が固定したい位置(例は左から10pxの位置)*/
}

.menu1 {
  display: flex;
  width: 100%;
}

.menu2 {
  display: flex;
  width: 100%;
}

.t_menu {
  width: 50%;
  height: 40px;
  /* background: blue; */
}

.logo {
  font-size: ' . ($_SESSION["windowsize"] / 13) . 'px;
  margin: 0 auto;
}

.info_title {
  position: relative;
  font-size: ' . ($_SESSION["windowsize"] / 17) . 'px;
}


.layout_title {
  font-size: 28px;
}

.layout {
  line-height: 20px;
}

';
}
