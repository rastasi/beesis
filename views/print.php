<?php

print '<center>';

// TÖRLÉS ADMIN ÁLTAL



if(isset($hzdel) && $admin == $adminpass)
	{
		db_query('DELETE FROM '. db_table_name($tema) .' WHERE azonosito = "'. db_escape($hzdel) .'"');
	}

// SZERKESZT

if (isset($erre) && $bekuld == 'igen')
	{
		csrf_check();
		if ($erre != '')
			{

				$datum = date("Y.n.j. H:i");
							
				$hz_uj = "UPDATE ". db_table_name($tema) ." SET tartalom = '". db_escape($erre) ."' WHERE azonosito = '". db_escape($ezt) ."'";
				$hz_uj2 = "UPDATE ". db_table_name($tema) ." SET hz6 = '" . $datum . "'  WHERE azonosito = '". db_escape($ezt) ."'";;

				db_query($hz_uj) or die('NEMJÓ: ' . mysql_error() );
				db_query($hz_uj2) or die('NEMJÓ: ' . mysql_error() );
				$bekuld = '';
			}
else
			{
				print('<center>Nem írtál be szöveget!</center>');
				$to = $to_;
				$tema_ = $tema__;
			}										 
	}										 										 


// HOZZÁSZÓL

if(isset($hozzaszolas) && $bekuld == 'igen' && $nev != '')
	{
		csrf_check();
		if ($hozzaszolas != '')
			{


				$hozzaszolas = str_replace("'", "&#039;", $hozzaszolas);
			
				$hzdat = "SELECT bekuldo, datum FROM ". db_table_name($tema) ." WHERE azonosito = '". db_escape($to) ."'";

				$adat2 = db_query($hzdat) or die(mysql_error());

				$adat = mysql_fetch_row( $adat2 );

				$datum = date("Y.n.j. H:i");
			
				$hz_uj = "INSERT INTO ". db_table_name($tema) ." (bekuldo, datum, naknek, tartalom, hz7 )
																			VALUES (
																										'". db_escape($nev) ."',
																									 	'". $datum ."',
																									 	'". db_escape($adat[0]) ."',
																									 	'". db_escape($hozzaszolas) ."',
																									 	'". db_escape($adat[1]) ."')";


				db_query($hz_uj) or die('NEMJÓ: ' . mysql_error() );

				$datum2 = date('U');
				db_query('UPDATE forums SET datum = "'. $datum2 .'" WHERE forumnev = "'. db_escape($tema) .'"');
				
				$bekuld = 'nem';
						
			}
		else
			{
				print('<center>Nem írtál be szöveget!</center>');
			}										 
										 
	}

// CIMKE
	
$cimke = db_query( "SELECT * FROM forums WHERE forumnev = '" . db_escape($tema) . "'") or die(mysql_error());
$cimke2 = mysql_fetch_row($cimke);
$cimke3 = "";
print '<p class="alcim">'.e($cimke2[1]).'</p>';

print($cimke3);

// OSSZ HZ OLDALAK


if (!isset($tol))
{
$tol = 0;
}

$tol2 = $tol;

$ig = $tol + $pagelimit;

$hzszam1 = db_query( "SELECT * FROM " . db_table_name($tema));
$hzszam2 = mysql_num_rows( $hzszam1 ) /$pagelimit;
$hzszam3 = (integer) $hzszam2	;
if($hzszam3 != $hzszam2)
{
$hzszam3 = $hzszam3 + 1;
}

$osztol = 0;
$oldalszam = 0;
$szamc = 1;

print '<p style="text-align: left; margin-left: 50">Oldalak: ';
while($oldalszam != $hzszam3)
	{
		if($osztol == $tol)
		{
		print '<a href="index.php?module=print&tema='.e($tema).'&&tol='.$osztol.'">['.$szamc.']</a> ';
		}
		else
		{
		print '<a href="index.php?module=print&tema='.e($tema).'&&tol='.$osztol.'">'.$szamc.'</a> ';
		}
		
		$osztol = $osztol + $pagelimit;
		$oldalszam = $oldalszam + 1;
		$szamc = $szamc + 1;
	}

print '</p>';

if($nev != '')
	{
	print	'<p>
				<center>
				<form action="index.php">
				<input type="hidden" name="module" value="add">
				<input type="hidden" name="tema" value="'.e($tema).'">
				<input type="hidden" name="to" value="">
				<input type="submit" value="ÚJ HOZZÁSZÓLÁS" class="topicsor">
				</form>
				</center>
			</p>';
	}

// HZ KIIRATÁS

$hozzaszolasok = db_query( "SELECT * FROM " . db_table_name($tema) . " ORDER BY azonosito DESC")
or die('nemjo '.mysql_error());

$sorok_szama = mysql_num_rows( $hozzaszolasok );
								
if ($sorok_szama != 0)
	{

		while($hz_tombbe = mysql_fetch_row($hozzaszolasok))
			{
			
			$matrix[] = $hz_tombbe;
			
			}


// TÉNYLEGES KIIRATÁS CIKLUSA


while($tol != $ig)

{
if($tol < count($matrix))
{


$hz = $matrix[$tol];

$hz[4] = bbcode_to_html($hz[4]);

							if ($hz[3] != '')
								{
									if ( $hz[3] == $nev )
										{
											$naknek = 'Válasz neki: '. e($hz[3]) .', '. e($hz[6]);
										}
									else
										{
											$naknek = 'Válasz neki: '. e($hz[3]);
										}
								}
							else
								{
									$naknek = '';
								};
			
								$hz_bk_ = db_query("SELECT  *
																									FROM nicks
																									WHERE nicknev = '". db_escape($hz[1]) ."'") or die(mysql_error());

								$hz_bk = mysql_fetch_row( $hz_bk_ );
								
	
								if ( $hz[1] == $nev)
									{
										$szerkeszt	= "<a href='index.php?module=edit&ezt=" . e($hz[0]) . "&&tema=".e($tema)."'><img src='images/edit.gif' border='0' title='Szerkeszt'></a>";
									}
								else
									{
										$szerkeszt = '';
									}

								if ($hz[5] != '')
									{
										$modositva = '<br>Módosítva: ' . e($hz[5]);
									}
								else
									{
										$modositva = '';
									}
					
// TÉNYLEGES KIIRATÁS

$hz_user = get_user_by_nick($hz[1]);

print '					<script language="JavaScript">
						function userinfo'.(int)$hz[0].'(){
  						ablak = open("userinfo.php?nick='.rawurlencode($hz[1]).'", "userinfo",
    					"width=500,height=500,status=no,menubar=no,scrollbars=yes"); }
					</script>';

print '<table width="550" style="margin-top: 10" cellspacing="0" cellpadding="5" border="0" class="topicsor szegely">
			<tr valign="top">
				<td rowspan="3" width="100">
				<center>
				<p class="nev">' . e($hz[1]) . ' ';

				if($admin == $adminpass)
					{
						print '<a href="index.php?module=print&tema='.e($tema).'&hzdel='.(int)$hz[0].'">'.$delikon.'</a>';
					}

print			'</p><img src="'.e($hz_user[4]).'" width="50" height="50" style="margin-top: 10">
				</center>
				</td>



				<td>
				<a href="javascript:userinfo'.(int)$hz[0].'()"><img src="images/nevjegy.gif" 					border="0" title="Névjegykártya"></a>
				<a href="mailto:'.e($hz_user[2]).'"><img src="images/mail.gif" border="0" 		title="E-mail"></a>
				<a href="'.e(safe_url('http://'.$hz_user[5])).'" target="_blank"><img src="images/internet.gif" border="0" title="Weblap"></a>
				<a href="index.php?module=privat_add&to='.e($hz[1]).'"><img src="images/sendpriv.gif" 					border="0" title="Privát küldése"></a>
				</td>
				<td>
					<div align="right">';


print 		 	e($hz[2]);
print				'<br>';
print 			$naknek;


print				'</div>
				</td>
			</tr>
			<tr>
				<td colspan="2">
				<p>';

				echo nl2br($hz[4]);

print			'</p>
				</td>
			</tr>
			<tr valign="bottom">
				<td>
				<p>
				 <i>
				 '.e($hz_user[3]).'
				 </i>
				</td>
				<td>
					<div align="right">
					'.$szerkeszt.'
					<a href="index.php?module=add&tema='. e($tema) .'&to='.(int)$hz[0].'">
					<img src="images/reply.gif" border="0" title="Válasz erre">
					</a>
					</div>
				</td>
			</tr>
		</table>

		';

// TÉNYLEGES KIIRATÁS VÉÉÉÉÉÉGGGGGGGGEEEEEEEEE



}
$tol = $tol + 1;


}
// OSSZ HZ OLDALAK


if (!isset($tol))
{
$tol = 0;
}

$tol2 = $tol;

$ig = $tol + $pagelimit;

$hzszam1 = db_query( "SELECT * FROM " . db_table_name($tema));
$hzszam2 = mysql_num_rows( $hzszam1 ) /$pagelimit;
$hzszam3 = (integer) $hzszam2	;
if($hzszam3 != $hzszam2)
{
$hzszam3 = $hzszam3 + 1;
}

$osztol = 0;
$oldalszam = 0;
$szamc = 1;


print '<p style="text-align: left; margin-left: 50">Oldalak: ';
while($oldalszam != $hzszam3)
	{
		if($osztol == ($tol - $pagelimit))
		{
		print '<a href="index.php?module=print&tema='.e($tema).'&&tol='.$osztol.'">['.$szamc.']</a> ';
		}
		else
		{
		print '<a href="index.php?module=print&tema='.e($tema).'&&tol='.$osztol.'">'.$szamc.'</a> ';
		}
		
		$osztol = $osztol + $pagelimit;
		$oldalszam = $oldalszam + 1;
		$szamc = $szamc + 1;
	}

print '</p>';
			

	}
		else
	{
		print '<p class="szoveg">A téma üres</p>';
	}


	?>
	</center>