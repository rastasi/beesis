<center><p class="subtitle">Hozzászólás szerkesztése</p></center>
<center>
<form action="?controller=posts&action=update" method="post" name="reg">
	{{csrf_field}}
	<input type="hidden" name="id" value="{{id}}">
	<input type="hidden" name="topic_id" value="{{topic_id}}">
	<textarea name="content" rows="8" cols="40" class="light_blue BlackText2 text_box">{{content}}</textarea><br/>
	<input type="submit" value="Mehet" class="light_blue BlackText2 text_box" style="margin-top: 10; margin-bottom: 10">
</form>
</center>
