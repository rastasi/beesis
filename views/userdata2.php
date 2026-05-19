<p class="alcim">Adatmódosítás Eredménye</p>
<center><table width="100%" cellpadding="10"><tr><td>


<?php
csrf_check();

if ( $mod_nickjelszo != '' )
			{
				if ( $mod_nickjelszo = $mod_nickjelszo2 )
						{
						
						$tisztitando = $mod_jelszo;

		while (strstr($tisztitando, '<' ) == true )
		 { 
			 $mem = strpos($tisztitando, '<');
			 $tisztitando[$mem] = '/';
		 }
		while (strstr($tisztitando, '>' ) == true )
		 { 
			 $mem = strpos($tisztitando, '>');
			 $tisztitando[$mem] = '/';
		 }


$mod_jelszo		= $tisztitando;

					$new_hash = password_make($mod_nickjelszo);
					db_query("UPDATE nicks SET nickjelszo = '". db_escape($new_hash) ."' WHERE nicknev = '". db_escape($nev) ."'");
					$jelszo = $new_hash;
					print '<p>+ A jelszavadat sikeresen megváltoztattad!</p>';
					
						}
				else
						{
						print '<p>- A két jelszó nem eggyezik!</p>';
						};
			}
else
			{
						print '<p>- A jelszavadat nem változtattad meg</p>';
			};
			

if ($uj_nickavatar != '')

		{
		
					$av_full = "avatars/" . $uj_nickavatar;
					db_query("UPDATE nicks SET nickavatar = '". db_escape($av_full) ."' WHERE nicknev = '". db_escape($nev) ."'");
					$avatar = $av_full;
					print '<p>+ Az avatarodat sikeresen megváltoztattad!</p>';
		
		}
else
		{
						print '<p>- Az avatarodat nem változtattad meg</p>';
		}

if ($mod_nickemail != '')

		{
$tisztitando = $mod_nickemail;
		while (strstr($tisztitando, '<' ) == true )
		 { 
			 $mem = strpos($tisztitando, '<');
			 $tisztitando[$mem] = '/';
		 }
		while (strstr($tisztitando, '>' ) == true )
		 { 
			 $mem = strpos($tisztitando, '>');
			 $tisztitando[$mem] = '/';
		 }
$mod_nickemail = $tisztitando;

					db_query("UPDATE nicks SET nickemail = '". db_escape($mod_nickemail) ."' WHERE nicknev = '". db_escape($nev) ."'");
					$email = $mod_nickemail;
					print '<p>+ Az e-mail címedet sikeresen megváltoztattad!</p>';
		
		}
else
		{
						print '<p>- Az e-mail címedet nem változtattad meg</p>';
		};
						
if ($mod_nickweblap != '')

		{
$tisztitando = $mod_nickweblap;
		while (strstr($tisztitando, '<' ) == true )
		 { 
			 $mem = strpos($tisztitando, '<');
			 $tisztitando[$mem] = '/';
		 }
		while (strstr($tisztitando, '>' ) == true )
		 { 
			 $mem = strpos($tisztitando, '>');
			 $tisztitando[$mem] = '/';
		 }
$mod_nickweblap= $tisztitando;
					db_query("UPDATE nicks SET nick7 = '". db_escape($mod_nickweblap) ."' WHERE nicknev = '". db_escape($nev) ."'");
					print '<p>+ A weblapod címét sikeresen megváltoztattad!</p>';
		
		}
else
		{
						print '<p>- A weblapod címét nem változtattad meg</p>'		;
		};
				
if ($mod_nickalair != '')

		{
$tisztitando = $mod_nickalair;
		while (strstr($tisztitando, '<' ) == true )
		 { 
			 $mem = strpos($tisztitando, '<');
			 $tisztitando[$mem] = '/';
		 }
		while (strstr($tisztitando, '>' ) == true )
		 { 
			 $mem = strpos($tisztitando, '>');
			 $tisztitando[$mem] = '/';
		 }
$mod_nickalair = $tisztitando;
					db_query("UPDATE nicks SET nickalair = '". db_escape($mod_nickalair) ."' WHERE nicknev = '". db_escape($nev) ."'");
					$alairas = $mod_nickalair;
					print '<p>+ Az aláírásodat sikeresen megváltoztattad!</p>';
		
		}
else
		{
						print '<p>- Az aláírásoadat nem változtattad meg</p>';
		};

$uj_nickavatar = '';
							
?> 		

<a href="index.php?module=select_cat"><u>Vissza a főoldalra</u></a>

</td></tr></table></center>