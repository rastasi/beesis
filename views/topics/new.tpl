<center><p class="subtitle">Új Téma létrehozása</p></center>
<form action="?controller=topics&action=create" method="post" style="margin-left: 10">
	{{csrf_field}}
	Kategória:
	<select name="category_id" size="1" style="margin-bottom: 3">{{category_options}}</select><br>
	Téma neve: <input type="text" name="name" size="20">
	<input type="submit" value="Létrehoz" class="Button" style="margin-top: 5">
</form>
