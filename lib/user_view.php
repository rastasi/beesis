<?php

// User lookup és render helper-ek.
// A nicks táblából egy sor: [0]=nicknev, [1]=jelszo, [2]=email, [3]=alair,
// [4]=avatar, [5]=weblap, [6..]=státusz/idő mezők.

function get_user_by_nick($nick) {
    return db_one("SELECT * FROM nicks WHERE nicknev = '" . db_escape($nick) . "'");
}

?>
