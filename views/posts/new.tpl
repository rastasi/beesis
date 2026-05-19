<center><p class="subtitle">Hozzászólás írása</p></center>
<center>
<form action="?controller=posts&action=create" method="post" name="reg">
	{{csrf_field}}
	<input type="hidden" name="topic_id" value="{{topic_id}}">
	<input type="hidden" name="parent_id" value="{{parent_id}}">
	<textarea name="content" rows="8" cols="40" class="light_blue BlackText2 text_box"></textarea><br/>
	<input type="submit" value="Mehet" class="light_blue BlackText2 text_box" style="margin-top: 10; margin-bottom: 10">
</form>
</center>
