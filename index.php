<?php
include 'lib/bootstrap.php';

session_register( 'nev' );
session_register( 'jelszo' );
session_register( 'avatar' );
session_register( 'alairas' );
session_register( 'email' );
session_register( 'bekuld' );
session_register( 'uj_nickavatar' );
session_register( 'theme' );
session_register( 'admin' );
session_register( 'aktual' );


$delikon = '<img src="images/delete.gif" border="0" title="Törlés (ADMIN JOG)">';
$nyil = '';


// KIJELENTKEZÉS - SÜTI TÖRLÉSE

$autologin = true;
$status = false;

if(isset($logout))
	{
		if($logout == 1)
			{
				
				db_query('UPDATE nicks SET nick9 = "0" WHERE nicknev = "'.db_escape($nev).'"') or die(mysql_error());
				$time = time() - 60000;
				$nev_bead = $nev;
				setcookie( 'nev_tarol' , $nev_bead, $time, "/");
				session_unset();
				$nev = '';
				$theme = '';
				$admin = '';
				$module = 'logout';
				$autologin = false;
				$status == true;
			}
	}




// SÜTI LÉTREHOZÁSA

if($nev != '' && !isset($nev_tarol) && $status == false)
	{
		$time = time() + 432000;
		$nev_bead = $nev;
		setcookie( 'nev_tarol' , $nev_bead, $time, "/");
		$status = true;
	}
	
// AUTÓMATIKUS BEJELENTKEZÉS
	
if(isset($nev_tarol) & $nev == '' & $autologin == true)
	{
	
		$nick_adat = db_query("SELECT * FROM nicks WHERE nicknev = '" . db_escape($nev_tarol) ."'") or die(mysql_error());
		
		if(mysql_num_rows($nick_adat) != 0)
			{
				$nick_sor = mysql_fetch_row($nick_adat);
				$jelszo_real =	$nick_sor[1];											
				$nev = $nev_tarol;
				$jelszo = $nick_sor[1];
				$alairas = $nick_sor[3];
				$avatar = $nick_sor[4];
				$email = $nick_sor[2];
				$time = time() + 432000;
				$nev_bead = $nev;
				setcookie( 'nev_tarol' , $nev_bead, $time, "/");

			}
	}

// SESSION FOLYAMATOK KIJÁTSZÁSA
// ALAP ÉRTÉKEK BEÁLLÍTÁA
	
if(isset($theme_temp))
	{
		$theme = $theme_temp;
	}

if(isset($admin_temp))
	{
		csrf_check();
		$admin = $admin_temp;
	}

		
if($theme == '')
	{
		$theme = $style;
	}

if(isset($tema))
	{
		$aktual = $tema;
	}
	
	
// ONLINE USEREK

if($nev != '')
	{
		$user_datum = date('U');
		$user_datum2 = date("Y.n.j. H:i");
		db_query('UPDATE nicks SET nick8 = "'. $user_datum .'" WHERE nicknev = "'.db_escape($nev).'"');
		db_query('UPDATE nicks SET nick10 = "'. $user_datum2 .'" WHERE nicknev = "'.db_escape($nev).'"');
		db_query('UPDATE nicks SET nick9 = "1" WHERE nicknev = "'.db_escape($nev).'"') or die(mysql_error());
	}
	
$userek = db_query("SELECT * FROM nicks");
	while ( $egy_user = mysql_fetch_row( $userek ) )
		{
			$most_date = date('U');
			$dat_kulonbseg = $most_date - $egy_user[6];
				if($dat_kulonbseg >= $online_limit)
					{
						 db_query('UPDATE nicks SET nick9 = "0" WHERE nicknev = "'. db_escape($egy_user[0]) .'"');
					}
		}
$on_userek = db_query("SELECT nicknev FROM nicks WHERE nick9 = '1'") or die(mysql_error());
	$on_userek_listaja[] = '';
	while ( $egy_on_user = mysql_fetch_row( $on_userek ) )
		{
			$on_userek_listaja[] = $egy_on_user[0];
		}


// ÚJ TÉMA LÉTREHOZÁSA

if (isset($ujtema) && $nev != '')
		{
			csrf_check();
			$datum = date('U');
			$uj_forum = 'forum_' . $datum;

			if ( $ujtema != '' )

				{

					db_query( "INSERT INTO forums (forumnev, forumleiras, forumtulaj, cat)
										VALUES ('". db_escape($uj_forum) ."', '". db_escape($ujtema) ."', '". db_escape($nev) ."', '". db_escape($ntcat) ."')") or die(mysql_error());


					db_query( "CREATE TABLE ". db_table_name($uj_forum) ." ( azonosito INT NOT NULL AUTO_INCREMENT, PRIMARY KEY ( azonosito ), bekuldo VARCHAR( 20 ), datum VARCHAR( 20 ), naknek VARCHAR(20), tartalom TEXT, hz6 VARCHAR( 50 ), hz7 VARCHAR( 50 ), hz8 VARCHAR( 50 ), hz9 VARCHAR( 50 ), hz10 VARCHAR( 50 ))" ) or die(mysql_error());


				}
		}

// ÚJ KATEGÓRIA LÉTREHOZÁSA
			
if(isset($ujcat))
	{
		csrf_check();
		if($admin == $adminpass)
			{
				db_query( "INSERT INTO forums_cat (cat, leiras)
							VALUES ('". db_escape($ujcat) ."', '". db_escape($ujcat_l) ."')");
			}
	}

include 'views/_header.php';

$valid_modules = array(
    'select_cat', 'select', 'print', 'add', 'edit', 'insert',
    'login', 'logout', 'reg', 'reg2',
    'privat_add', 'privat_read',
    'users', 'userdata', 'userdata2',
    'admin', 'theme', 'avatars_new', 'manual'
);

if (!isset($module) || !in_array($module, $valid_modules)) {
    $module = 'select_cat';
}

include 'controllers/' . $module . '.php';

include 'views/_sidebar.php';
include 'views/_footer.php';

?>