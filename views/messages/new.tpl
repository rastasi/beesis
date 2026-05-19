<center><p class="subtitle">Privát írása neki: {{recipient}}</p></center>
<center>
<form action="?controller=messages&action=create" method="post" name="reg">
	{{csrf_field}}
	<input type="hidden" name="recipient" value="{{recipient}}">
	<textarea name="content" rows="8" cols="40" class="light_blue text text_box"></textarea><br/>
	<input type="submit" value="Mehet" class="light_blue text text_box" style="margin-top: 10; margin-bottom: 10">
</form>
</center>
