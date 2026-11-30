<html>
<head>
<title>Football playes details</title>
</head>
<body>
<h2>List of football players</h2>
<?php
$student = array("messi", "neymar", "ronaldo", "benzema", "pele");
echo "<table border='1'>";

echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>Student Name</th>";
echo "</tr>";

for ($i=0;$i<count($student);$i++)
{

echo "<tr>";
echo "<td>".($i+1)."</td>";
echo "<td>".$student[$i]."</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>
