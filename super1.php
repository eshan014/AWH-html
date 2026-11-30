<?php
$name = $_POST['name']??'Guest';
$age = (int)($_POST['age']??0);
echo "hello," .$name;
echo '<a href="sup1.html"><br>Enter another name</a>';
?>