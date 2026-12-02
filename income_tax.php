<html>
<body>
<form method="post" action="">
    Income: <input name="income">
    <button type="submit">Calculate tax</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $income = trim($_POST['income'] ?? "");

     
    if (!preg_match("/^[0-9 ]+$/", $income))
    {
    echo "Income should only be numbers";
    exit;
    }
    else
    {
          if ($income <= 250000) {
        echo "<br>Income: " . $income . "rs";
        echo "<br>No tax<br>";
    }

    elseif ($income <= 500000) {
        $tax = $income * 5 / 100;
        echo "<br>Income: " . $income . "rs";
        echo "<br>Tax is " . $tax . "rs";
    }

    elseif ($income <= 1000000) {
        $tax = $income * 20 / 100;
        echo "<br>Income: " . $income . "rs";
        echo "<br>Tax is " . $tax . "rs";
    }


    else {
        $tax = $income * 30 / 100;
        echo "<br>Income: " . $income . "rs";
        echo "<br>Tax is " . $tax . "rs";
    }
    }

}
?>
</body>
</html>
