<table border="0" width="100%" cellpadding="0" cellspacing="10">
	<tr><td><p class="menu_font">Adminisztráció</p></td></tr>
	<tr><td>
		{{user_links}}
		{{admin_links}}
		{{admin_exit_link}}
	</td></tr>

	<tr><td><p class="menu_font">Bővítés</p></td></tr>
	<tr><td>
		<a href="?controller=topics&action=new">Téma létrehozása</a><br>
		<a href="?controller=settings&action=theme">Skin választása</a><br>
	</td></tr>

	<tr><td><p class="menu_font">A Navigátor</p></td></tr>
	<tr><td>
		{{topic_new_link}}
		{{current_topic_link}}
		<a href="?controller=categories&action=index">Kategória választása</a><br>
		<a href="?controller=topics&action=index">Összes téma</a><br>
	</td></tr>

	<tr><td><p class="menu_font">Kiegészítők</p></td></tr>
	<tr><td>
		{{messages_link}}
		<a href="?controller=users&action=index">Taglista</a><br>
		<a href="?controller=pages&action=manual">Házirend</a>
	</td></tr>

	<tr><td><p class="menu_font">Adatok</p></td></tr>
	<tr><td>
		Kategóriák: {{category_count}}<br>
		Témák: {{topic_count}}<br>
		Tagok: {{user_count}}<br>
		Online tagok: {{online_count}}
	</td></tr>

	<tr><td><p class="menu_font">Online Tagok</p></td></tr>
	<tr><td>
		{{online_users}}
	</td></tr>
</table>
