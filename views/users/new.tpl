<center><p class="alcim">Regisztráció</p></center>

<center>
<p>{{status_message}}</p>

<form action="?controller=users&action=create" method="post">
	{{csrf_field}}
	<table border="0" width="450" cellpadding="2" cellspacing="2">
		<tr valign="top">
			<td><p class="szoveg" align="right">Nickneved:</p></td>
			<td><input type="text" name="username" size="10" maxlength="10"></td>
		</tr>
		<tr valign="top">
			<td><p align="right">Jelszavad:</p></td>
			<td><input type="password" name="password" size="10" maxlength="50"></td>
		</tr>
		<tr valign="top">
			<td><p align="right">Jelszavad még1x:</p></td>
			<td><input type="password" name="password2" size="10" maxlength="50"></td>
		</tr>
		<tr>
			<td><p class="szoveg" align="right">Avatar:</p></td>
			<td>
				<script language="JavaScript">
					function chooseAvatar() {
						window.open('avatars.php', 'avatars', 'width=200,height=500,status=no,menubar=no,scrollbars=yes');
					}
				</script>
				<p><a href="javascript:chooseAvatar()">Tallózás...</a></p>
				<input type="text" name="avatar" size="10">
			</td>
		</tr>
		<tr valign="top">
			<td><p class="szoveg" align="right">E-mail címed:</p></td>
			<td><input type="text" name="email" size="20" maxlength="120"></td>
		</tr>
		<tr valign="top">
			<td><p class="szoveg" align="right">Weblap címed:</p></td>
			<td>http:// <input type="text" name="website" size="20" maxlength="120"></td>
		</tr>
		<tr valign="top">
			<td><p align="right">Aláírásod:</p></td>
			<td><textarea name="signature" rows="3" cols="30" maxlength="120"></textarea></td>
		</tr>
		<tr>
			<td></td>
			<td><input type="submit" value="Mehet"></td>
		</tr>
	</table>
</form>
</center>
