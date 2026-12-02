<html>
<body>
<table border=1>
<tr>
<th>ELECTRICITY</th>
<th> Amount</th>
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
    $name = trim($_POST['name'] ?? "");
    $cno = trim($_POST['cno'] ?? "");
    $units = trim($_POST['cu'] ?? "");
     
    if (!preg_match("/^[a-zA-Z ]+$/", $name))
    {
    echo "Enter a valid name (letters only)<br>";
    exit;
    }
    else
    {
    echo "Name: " . $name . "<br>";
    }

    if (!preg_match("/^[0-9 ]+$/", $cno))
    {
    echo "Enter a valid Consumer Number (numbers only)<br>";
    exit;
    }
    else
    {
    echo "Consumer Number: " . $cno . "<br>";
    }
     
    if (!preg_match("/^[0-9 ]+$/", $units))
    {
    echo "Enter valid unit (numbers only)";
    exit;
    }
    else
    {
          if ($units <= 100) {
        $bill = $units * 1.50;
        echo "<br>" . $uints . " = bill is " . $bill ."";
    }

    elseif ($units <= 200) {
        $bill = (100 * 1.50) +
                (($units - 100) * 2.50);
        echo "<br>" . $units . " = bill is " . $bill ."";
    }

    elseif ($units <= 300) {
        $bill = (100 * 1.50) +
                (100 * 2.50) +
                (($units - 200) * 4.00);
        echo "<br>" . $units . " = bill is " . $bill ."";
    }

    else {
        $bill = (100 * 1.50) +
                (100 * 2.50) +
                (100 * 4.00) +
                (($units - 300) * 5.00);
        echo "<br>" . $units . " = bill is " . $bill ."";
    }
    }

}
?>
</body>
</html>
