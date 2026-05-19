<center><p class="subtitle">Bejelentkezés</p></center>

<center>
{{login_status}}
<table border="0" class="" width="300" height="225">
	<tr>
		<td>
			<center>
				<form action="?controller=sessions&action=create" method="post">
					{{csrf_field}}
					<p>Nickneved:
					<input type="text" name="username" size="10" maxlength="15"></p>
					<p>Jelszavad:
					<input type="password" name="password" size="10" maxlength="50"></p>
					<input type="submit" value="Belépés" style="margin-top: 10">
				</form>
				<p><a href="?controller=users&action=new">Regisztráció</a></p>
			</center>
		</td>
	</tr>
</table>
</center>
