<?php
include 'lib/bootstrap.php';

$rows_html = '';
$dir = opendir('./avatars');
while (($entry = readdir($dir)) !== false) {
    if ($entry == '.' || $entry == '..' || $entry == '.keep') continue;
    $entry_e = e($entry);
    $rows_html .= '<p><a href="#" onclick="chooseAvatar(\'' . $entry_e . '\'); return false;">'.
                  '<img src="avatars/' . $entry_e . '" border="0" width="100" height="100"></a></p>';
}
closedir($dir);

$t = new Template();
$t->assign('avatar_rows', $rows_html);
echo $t->render('views/users/avatar_picker.tpl');
?>
