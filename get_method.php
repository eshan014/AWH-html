<html>
<body>
<form method="get" action="">
Name: <input name="name">
<button type="submit">send</button>
</form>

<?php
$name = $_GET['name']??'Guest';
$age = (int)($_GET['age']??0);
echo "hello," .htmlspecialchars($name);

?></body>
</html>