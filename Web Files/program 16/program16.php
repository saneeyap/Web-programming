<html>
<head>
<title>Calculate Electricity Bill</title>

<style>
    body {
        background-color: #ffffff;
        font-family: Arial, sans-serif;
        padding-top: 40px;
        text-align: center;
    }

    #page-wrap {
        width: 350px;
        margin: auto;
        background: #fafafa;
        padding: 25px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 0 6px rgba(0,0,0,0.1);
    }

    h1 {
        font-size: 22px;
        margin-bottom: 20px;
        color: #222;
    }

    input[type="number"],
    input[type="submit"] {
        width: 92%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #bbb;
        border-radius: 5px;
        font-size: 15px;
    }

    input[type="submit"] {
        background-color: #444;
        color: white;
        border: none;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #222;
    }
</style>

</head>

<?php
$result_str = $result = '';
if (isset($_POST['unit-submit'])) {
$units = $_POST['units'];
if (!empty($units)) {
$result = calculate_bill($units);
$result_str = 'Total amount for ' . $units . ' units: Rs. ' . $result;
}
}

function calculate_bill($units) {
if($units <= 100) {
$bill = $units * 5;
} else if($units > 100 && $units <= 200) {
$bill = (100 * 5) + (($units - 100) * 7.5);
} else {
$bill = (100 * 5) + (100 * 7.5) + (($units - 200) * 10);
}
return number_format((float)$bill, 2, '.', '');
}
?>

<body>
<div id="page-wrap">
<h1>Calculate Electricity Bill</h1>

<form action="" method="post" id="quiz-form">
    <input type="number" name="units" id="units" placeholder="Enter number of units" />
    <input type="submit" name="unit-submit" id="unit-submit" value="Submit" />
</form>

<div>
    <?php echo '<br />' . $result_str; ?>
</div>

</div>
</body>
</html>
