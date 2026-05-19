<?php
include 'lib/bootstrap.php';
session_register( 'theme' );
?>
<html>
<head>
  <title><?php print $cim ?></title>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="GENERATOR" content="Quanta Plus">
  <link rel="StyleSheet" href="styles/<?php print $theme ?>" type="text/css" />
</head>
<body class="alap bg">

<center><p class="alcim">Névjegykártya</p></center>

<?php



if($theme == '')
	{
		$theme = $style;
	}
	


//USER INFÓ

$hz_user_ = db_query("SELECT * FROM nicks WHERE nicknev = '".db_escape($nick)."'");
$hz_user = mysql_fetch_row($hz_user_);


if(mysql_num_rows($hz_user_) != 0)
{

// HZ SZÁM

$eredmeny2 = db_query( "SELECT * FROM forums") or die (mysql_error());

$szamlalo = 0;

while ($eredmeny1 = mysql_fetch_row($eredmeny2))
	{

	$eredmeny = $eredmeny1[0];
	$egytopik2 =  db_query("SELECT * FROM ". db_table_name($eredmeny) ." WHERE bekuldo = '". db_escape($nick) ."'") or die (mysql_error());
	$egytopik = mysql_num_rows($egytopik2);
	$szamlalo = $szamlalo + $egytopik;
	
	}

if($szamlalo > 15)
	{
		if($szamlalo > 50)
			{
				if($szamlalo > 100)
					{
						$rang = "Iskolás";
					}
				else
					{
						$rang = "Óvodás";
					}
			}
		else
			{
				$rang = "Csecsemő";
			}
	}
else
	{
		$rang = "Embrió";
	}
print '


	<table border="0" width="100%" cellpadding="30">
		<tr valign="top">
			<td width="100">
				<?php
				<center>
				<img src="'.e($hz_user[4]).'" width="100" height="100" class="szegely">
				<p class="nev">' . e($nick) . '</p>
				<p class="nev">' . $rang . '</p>
				</center>
			</td>
			<td>
			Honlap: <a href="'.e(safe_url('http://'.$hz_user[5])).'" target="blank">'.e($hz_user[5]).'</a><br>
			E-mail cím: <a href="mailto:'.e($hz_user[2]).'">'.e($hz_user[2]).'</a><br>
			Hozzászólások száma: '.(int)$szamlalo.'<br>
			Utolsó belépés: '.e($hz_user[8]).'
			</td>
		</tr>
	</table>
<center><p calss="tema"><a href="javascript:close()">Ablak bezárása</a></p></center>';

}
else
{
print 'A felhasználó nem található az adatbázisban.<br>
Valószínűleg az adminisztrátor törölte a rendszerből.
<center><p calss="tema"><a href="javascript:close()">Ablak bezárása</a></p></center>';
}
?>
</body></html>