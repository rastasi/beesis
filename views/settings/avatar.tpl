<center><p class="subtitle">Új avatar feltöltése</p></center>
<center class="text">
A BeeSis 50x50 pixeles, JPG vagy GIF formátumú fájlokat képes helyesen megjeleníteni.
<p>{{status_message}}</p>
<table border="0" width="450" align="center" cellpadding="2" cellspacing="2">
	<tr>
		<td>
			<form enctype="multipart/form-data" action="?controller=settings&action=avatar_update" method="post">
				{{csrf_field}}
				<input type="file" name="avatar_file">
		</td>
		<td>
				<input type="submit" value="Feltölt">
			</form>
		</td>
	</tr>
</table>
</center>
