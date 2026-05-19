<center><p class="alcim">Skin választása</p></center>

<form action="index.php?module=select" method="post"><?php print csrf_field(); ?>
		Válassz színösszeállítást:
			<select name="theme_temp" size="1">
			<?php
				$stilusok = opendir('styles') or die('nemjó');
				
				while($egystilus = readdir($stilusok))
					{
						if($egystilus != '..' & $egystilus != '.')
							{
								print '<option value="' . e($egystilus) . '">' . e($egystilus) . '</option>';
							}
					}
			?>
			</select>
			<input type="submit" value="Mehet">
</form>

<?php

if($nev != '')
{
print '<center><p class="alcim">Saját stíluslap létrehozása</p></center>

<p class="szoveg">Létrehozhatsz saját színösszeállítás, egy kis számítástechnikai előképzetséggel.
Csak le kell töltened egy minta-stíluslapot, majd a beleírt kommentek segítségével
a kívánt színkódokat. Ezek után már csak be kell töltened a kész fájlt BeeSis rendszerbe.</p>
<p><a href="styles/style.css"><center>Minta fájl letöltése</center></a></p>


<center><p class="alcim">Új stíluslap feltöltése</p></center>

			<form enctype="multipart/form-data" action="index.php?module=theme" method="post">'.csrf_field().'
Feltöltendő stíluslap: 	<input type="file" name="feltoltendo_theme">
	
			<input type="submit" value="Feltölt">
			</form>';

	if (isset($feltoltendo_theme))
		{
			csrf_check();
			if (validate_css_upload('feltoltendo_theme'))
				{
					$safe_name = safe_filename($_FILES['feltoltendo_theme']['name']);
					move_uploaded_file($_FILES['feltoltendo_theme']['tmp_name'], './styles/' . $safe_name);
					print 'A feltöltés sikeres!';
				}
			else
				{
					print 'Érvénytelen CSS fájl (max 50KB, csak .css, nincs PHP-tag).';
				}
		}
		
}
else
{

print 'Tipp: A regisztrált felhasználók létrehozhatnak saját stíluslapokat!';

}
?>
