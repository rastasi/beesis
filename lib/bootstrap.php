<?php

// Közös bootstrap: HTTP charset, session, konfiguráció, DB kapcsolat.
// Minden belépési pont (index.php, userinfo.php, avatars.php) ezt include-olja.

header('Content-Type: text/html; charset=UTF-8');
session_start();

include 'adatok.php';
include 'lib/db.php';
include 'lib/security.php';
include 'lib/text.php';
include 'lib/auth.php';
include 'lib/user_view.php';
include 'lib/upload.php';
include 'lib/csrf.php';
include 'lib/password.php';

$nick_bazis = mysql_connect( $bazis_host, $bazis_user, $bazis_jelszo) or die ('Nem sikerült kapcslódni a MySQL adatbázishoz, az oldal így halott. Kérlek írj e-mailt a tasi9@freemail.hu címre');
mysql_select_db( $bazis_nev, $nick_bazis ) or die(mysql_error());
mysql_query("SET NAMES utf8", $nick_bazis);

?>
