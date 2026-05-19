<?php

// Vékony wrapper a mysql_* függvények fölött.
// Cél: egységes felület + user input escape-elése (SQL injection elleni védelem).
// Viselkedés: nem die-ol hibára (a hívók saját or die() pattern-jeit nem akarjuk
// felülbírálni); pontosan ugyanazt adja vissza mint a natív mysql_*.

function db_query($sql) {
    return mysql_query($sql);
}

function db_escape($s) {
    return mysql_real_escape_string($s);
}

// Tábla- vagy oszlopnévhez: csak alfanumerikus + underscore engedélyezett.
// Identifier-eket nem lehet stringként escape-elni, ezért whitelist kell.
function db_table_name($s) {
    return preg_replace('/[^a-zA-Z0-9_]/', '', $s);
}

function db_one($sql) {
    $r = mysql_query($sql);
    return $r ? mysql_fetch_row($r) : false;
}

function db_all($sql) {
    $r = mysql_query($sql);
    $rows = array();
    if ($r) {
        while ($row = mysql_fetch_row($r)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

?>
