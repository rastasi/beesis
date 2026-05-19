<center><p class="alcim">Új avatar feltöltése</p></center>
<center class="szoveg">

A BeeSis 50x50 pixeles, JPG vagy GIF formátumú fájlokat képes helyesen megjeleníteni.

<table border="0" class="" width='450' align="center" cellpadding="2" cellspacing="2">
	<tr>
		<td>
			<form enctype="multipart/form-data" action="index.php?module=avatars_new" method="post"><?php print csrf_field(); ?>
			<input type="file" name="feltoltendo_avatar">
		</td>
		<td>
			<input type="submit" value="Feltölt">
			</form>
		</td>
	</tr>
</table>
</center>				
<?php
	if (isset($feltoltendo_avatar))
		{
			csrf_check();
			if (validate_image_upload('feltoltendo_avatar'))
				{
					$datum = date('U');
					$ext = preg_replace('/.*\./', '', $_FILES['feltoltendo_avatar']['name']);
					$ext = preg_replace('/[^a-zA-Z0-9]/', '', $ext);
					move_uploaded_file($_FILES['feltoltendo_avatar']['tmp_name'], './avatars/' . $datum . '.' . $ext);
					print 'A feltöltés sikeres!';
				}
			else
				{
					print 'Érvénytelen kép (max 200KB, JPG/GIF/PNG).';
				}
		}
?>
