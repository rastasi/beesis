<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Válassz avatart!</title>
<link href="styles/style.css" type="text/css" rel="stylesheet">
<script language="JavaScript">
function chooseAvatar(name) {
    if (window.opener && window.opener.document.forms[0]) {
        var inputs = window.opener.document.getElementsByName('avatar');
        if (inputs.length > 0) {
            inputs[0].value = name;
        }
    }
    window.close();
}
</script>
</head>
<body class="bg">
{{avatar_rows}}
</body>
</html>
