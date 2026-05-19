<center><p class="subtitle">Bejelentkezés mint adminisztrátor</p></center>

<form action="?controller=sessions&action=admin_create" method="post">
	{{csrf_field}}
	Adminisztrációs jelszó:
	<input type="password" name="admin_password" size="20">
	<input type="submit" value="Mehet">
</form>
