<?php

header('Content-Type: text/html; charset=UTF-8');
session_start();

include 'config.php';

include 'lib/db.php';
include 'lib/security.php';
include 'lib/text.php';
include 'lib/auth.php';
include 'lib/upload.php';
include 'lib/csrf.php';
include 'lib/password.php';
include 'lib/template.php';

$connection = mysql_connect(
    $config['database_host'],
    $config['database_user'],
    $config['database_password']
) or die ('Nem sikerült kapcsolódni a MySQL adatbázishoz, az oldal így halott.');
mysql_select_db($config['database_name'], $connection) or die(mysql_error());
mysql_query("SET NAMES utf8", $connection);

?>
