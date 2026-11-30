<html>
<body>
<table border=1>
<tr>
<th> ATTENDANCE PERCENTAGE</th>
<th> SCORE </th>
</tr>
<tr>
<td> 91-100</td>
<td> 8 </td>
</tr>
<tr>
<td> 87-90</td>
<td> 7 </td>
</tr>
 <tr>
<td> 83-86</td>
<td> 5 </td>
</tr>
<tr>
<td> 79-82</td>
<td> 3 </td>
</tr>
<tr>
<td> 75-78</td>
<td> 1 </td>
</tr>
</table>
<form method="post" action="">
    Name: <input name="name">
    Consumer Number: <input name="cno">
    Consumer Unit: <input name="cu">
    <button type="submit">Send</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? "";
    $cno = (int)($_POST['cno'] ?? 0);
    $cu = (int)($_POST['cu'] ?? 0);
    echo "Name: " . $name;
    if ($cu < 100) {
        echo "<br>" . $cu . " = bill is 200rs";
    }
    elseif ($cu >= 100 && $attper < 150) {
       $bal = $cu - 100;
       $price = 200 + $bal * .50;
       echo "<br>" . $cu . " = bill is " . $price ."";
    }
    elseif ($cu >= 150 && $attper <= 200) {
       $bal = $cu - 100;
       $price = 200 + 50 * .50 + $bal * .75;
       echo "<br>" . $cu . " = bill is " . $price ."";
    }
    elseif ($cu > 200) {
       $bal = $cu - 100;
       $price = 200 + 50 * .50 + 50 * .75 + $bal * 1.00;
       echo "<br>" . $cu . " = bill is " . $price ."";
    }
    else {
        echo "<br>" . $ci . " I dont know";
    }
}
?>
</body>
</html>
