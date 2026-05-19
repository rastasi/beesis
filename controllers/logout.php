<?php
db_query('UPDATE nicks SET nick9 = "0" WHERE nicknev = "'.db_escape($nev).'"');
include 'views/logout.php';
?>
