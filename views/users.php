<center><p class="alcim">Taglista</p></center>
<?php


// USER TÖRLÉSE ADMIN ÁLTAL

if(isset($deluser) & $admin == $adminpass)
	{
		db_query('DELETE FROM nicks WHERE nicknev = "'. db_escape($deluser) .'"');
	}



// TAGOK KIÍRÁSA

$userek = db_query("SELECT * FROM nicks ORDER BY nicknev");

$userszam = mysql_num_rows( $userek );

print '<center>
		<table border="0" width="100%" cellspacing="10" class="">
			<tr>
				<td><i>avatara</i></td>
				<td><i>neve</i></td>
				<td><i>e-mail címe</i></td>
				<td><i>honlapja</i></td>';
print '		</tr>';

$sz = 0;

	while ( $egy_user = mysql_fetch_row( $userek ) )
		{ 

$sz = $sz + 1;
print '			<script language="JavaScript">
						function userinfo'.(int)$sz.'(){
  						ablak = open("userinfo.php?nick='.rawurlencode($egy_user[0]).'", "userinfo",
    					"width=500,height=500,status=no,menubar=no,scrollbars=no"); }
				</script>';
print '		<tr>';
print '			<td><img src="'.e($egy_user[4]).'" width="35" height="35"></td>';
print '			<td>'.e($egy_user[0]);

if($admin == $adminpass)
	{
		print '<a href="index.php?module=users&deluser='.e($egy_user[0]).'">'.$delikon.'</a>';
	}

print '</td>';

print '			<td><a href="mailto:'.e($egy_user[2]).'">'.e($egy_user[2]).'</a></td>';
print '			<td><a href="'.e(safe_url('http://'.$egy_user[5])).'" target="_blank">'.e($egy_user[5]).'</a></td>';

print '			<td><a href="javascript:userinfo'.(int)$sz.'()"><img src="images/nevjegy.gif" 				                     border="0" title="Névjegykártya"></a></td>';

print '			<td><a href="index.php?module=privat_add&to='.e($egy_user[0]).'"><img src="images/sendpriv.gif" 				                     border="0" title="Privát neki: '.e($egy_user[0]).'"></a></td>';

print '		</tr>';

		};

print '</table>'
?>