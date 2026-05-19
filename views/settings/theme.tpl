<center><p class="subtitle">Skin választása</p></center>

<form action="?controller=settings&action=theme_update" method="post">
	{{csrf_field}}
	Válassz színösszeállítást:
	<select name="theme_name" size="1">{{theme_options}}</select>
	<input type="submit" value="Mehet">
</form>

{{upload_form}}
