<html>
<head>
</head>
<body bgcolor="Chocolate">
<h2>Student Names</h2>

<?php

$name = ["Eshan", "Alex", "John", "Doe"];
$t = $name;
echo "<h3>Displaying using print_r()</h3>";
print_r($t);
echo "<br><br>";
echo "<h3?sorting using arsort()</h3>";
arsort($name);
print_r($name);

?>

</body>
</html>