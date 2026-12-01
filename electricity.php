<html>
<body>
<table border=1>
<tr>
<th>ELECTRICITY</th>
<th> SCORE </th>
</tr>
<tr>
<td>Up to 100</td>
<td>1.50</td>
</tr>
<tr>
<td>101-200</td>
<td>2.50</td>
</tr>
 <tr>
<td>201-300</td>
<td>4.00</td>
</tr>
<tr>
<td>Above 300</td>
<td>5</td>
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
    echo "Name: " . $name ;
    if ($cu < 100) {
        $bal = $cu * 1.50;
        echo "<br>" . $cu . " = bill is " . $bal ."";
    }        
    elseif ($cu >= 101 && $cu <= 200) {
       $bal = $cu * 2.50;
       echo "<br>" . $cu . " = bill is " . $bal ."";
    }
    elseif ($cu >= 201 && $cu <= 300) {
       $bal = $cu * 4.00;
       echo "<br>" . $cu . " = bill is " . $bal ."";
    }
    elseif ($cu > 300) {
       $bal = $cu * 5.00;
       echo "<br>" . $cu . " = bill is " . $bal ."";
    }
    else {
        echo "<br>" . $ci . " I dont know";
    }
}
?>
</body>
</html>
