</td>
<td width="170" class="bg3">

<table border="0" width="100%" cellpadding="0" cellspacing="10">
	<tr>
		<td>
		
		<?

	if($admin == $adminpass)
		{
			print '<p class="alert">Figyelem!<br>ADMIN MÓD</p>';
					
		}

?>

		
		<p class="menu_font">Adminisztráció</p>
		</td>
	</tr>
	<tr>
		<td>
			<?php

				if($nev == '')
					{						
					print		$nyil . "<a href='index.php?module=login'>Bejelentkezés</a><br>
								$nyil  <a href='index.php?module=reg'>Regisztráció</a><br>";
					}
				else
					{
					print  		$nyil . "<a href='index.php?module=userdata'>Adatmódosítás</a><br>
								$nyil  <a href='index.php?logout=1'>Kijelentkezés [ ".e($nev)." ]</a><br>";
					}			
					
				if($admin != $adminpass)
					{
					print 		$nyil . "<a href='index.php?module=admin'>BeeAdmin belépés</a><br>";
					}
				else
					{
					print 		$nyil . "<a href='index.php?module=select_cat&admin_temp='>BeeAdmin kilépés</a><br>";
					}
			?>
	<tr>
		<td>
			
			<p class="menu_font">Bővítés</p>
			
		</td>
	</tr>
	<tr>
		<td>
			<?
						
					print $nyil .  "<a href='index.php?module=insert'>Téma létrehozása</a><br>";
					print $nyil . "<a href='index.php?module=theme'>Skin választása</a><br>";
					//print $nyil . "<a href='index.php?module=avatars_new'>Avatar feltöltése</a><br>";
						
			?>
		</td>
	</tr>
	<tr>
		<td>
		<p class="menu_font">A Navigátor</p>
		</td>
	</tr>
	<tr>
		<td>
			<?php

				if($nev != '' & isset($tema))
					{
						print $nyil . "<a href='index.php?module=add&tema=".e($tema)."&to='>Új hozzászólás</a><br>";
					}

				if($aktual != '' & !isset($tema))
					{
						print $nyil . "<a href='index.php?module=print&tema=".e($aktual)."'>Aktuális téma</a><br>";
					}
						print $nyil . "<a href='index.php?module=select_cat'>Kategória választása</a><br>";

				if($module != 'select')
					{
						print $nyil . "<a href='index.php?module=select'>Összes téma</a><br>";
					}

				if(isset($tema))
					{
						print $nyil . "<a href='index.php?module=print&tema=".e($tema)."'>Frissítés</a><br>";
					}
				else
					{
						print $nyil . "<a href='index.php?module=select_cat'>Frissítés</a><br>";
					}
			?>
		</td>
	</tr>
	<tr>
		<td>
		<p class="menu_font">Kiegészítők</p>
		</td>
	</tr>
	<tr>
		<td>
			<?php
				
				$mypriv = db_query("SELECT * FROM privats WHERE cimzett = '".db_escape($nev)."' AND status ='0'" ) or die(mysql_error());
				$myprivnum = mysql_num_rows($mypriv);
				$mypriv2 = db_query("SELECT * FROM privats WHERE cimzett = '".db_escape($nev)."'");
				$myprivnum2 = mysql_num_rows($mypriv2);

					
				if($nev != '')
					{
						print $nyil . "<a href='index.php?module=privat_read'>Privát üzenetek [ ".$myprivnum."/".$myprivnum2." ]</a><br>";	
					}

						print $nyil . "<a href='index.php?module=users'>Taglista</a><br>";
						print $nyil . "<a href='index.php?module=manual'>Házirend</a>";
					
			?>		
		</td>
	</tr>
	<tr>
		<td>
		<p class="menu_font">Adatok</p>
		</td>
	</tr>

	<tr>
		<td>
		<?php
		$xcat_szam_ = db_query("SELECT * FROM forums_cat") 
		or die (mysql_error());
		$xcat_szam = mysql_num_rows( $xcat_szam_ );

		print 'Kategóriák: ' . $xcat_szam . '<br>';
		
		$xtema_szam_ = db_query("SELECT * FROM forums") 
		or die (mysql_error());
		$xtema_szam = mysql_num_rows( $xtema_szam_ );

		print 'Témák: ' . $xtema_szam . '<br>';
		
		$xtag_szam_ = db_query("SELECT * FROM nicks") 
		or die (mysql_error());
		$xtag_szam = mysql_num_rows( $xtag_szam_ );
		
		print 'Tagok: ' . $xtag_szam . '<br>';
		$xon_szam = count($on_userek_listaja) - 1;
		print 'Online tagok: ' . $xon_szam;
		

?>
		</td>
	</tr>
	<tr>
		<td>
		<p class="menu_font">Online Tagok</p>
		</td>
	</tr>
	<tr>
		<td>
		<?php
			
		if(count($on_userek_listaja) != 1)
					{
						foreach($on_userek_listaja	as $egy_on_tag)
							{
								if($egy_on_tag != '')
									{
										print e($egy_on_tag) . '<br>';
									}
							}
					}
				else
					{
						print '<span style="font-size: 10">(nincs bejelentkezett tag)</span>';
					}
		?>
		</td>
	</tr>
</table>


</td>
</tr>
</table>
