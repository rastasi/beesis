<center><p class="subtitle">Új Kategória létrehozása</p></center>
<form action="?controller=categories&action=create" method="post" style="margin-left: 10">
	{{csrf_field}}
	Kategória neve: <input type="text" name="name" size="20" style="margin-bottom: 5"><br>
	Kategória leírása: <textarea name="description" cols="40" rows="3"></textarea><br>
	<input type="submit" value="Létrehoz" class="Button" style="margin-top: 5">
</form>
