<html>
<head>
<title>Student Details</title>
</head>
<body>
<h2>List of s3 MCA students</h2>
<?php
$student = array("anhinav", "ajay", "amalda", "ameen", "anamika");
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
