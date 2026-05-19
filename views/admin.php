<center><p class="alcim">Bejelentkezé mint adminisztrátor</p></center>

<form action="index.php?module=select_cat" method="post"><?php print csrf_field(); ?>
		Adminisztrációs jelszó: 
			<input type="password" name="admin_temp" size="20">
			</select>
			<input type="submit" value="Mehet">
</form>