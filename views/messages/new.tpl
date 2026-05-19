<center><p class="alcim">Privát írása neki: {{recipient}}</p></center>
<center>
<form action="?controller=messages&action=create" method="post" name="reg">
	{{csrf_field}}
	<input type="hidden" name="recipient" value="{{recipient}}">
	<textarea name="content" rows="8" cols="40" class="vilagoskek szoveg terdoboz"></textarea><br/>
	<input type="submit" value="Mehet" class="vilagoskek szoveg terdoboz" style="margin-top: 10; margin-bottom: 10">
</form>
</center>
