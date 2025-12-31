<html>
<head>
    <title>BOOK</title>
</head>
<body>
<center>
<h2>BOOK</h2>
<form name="book" action="program17.php" method="post">
BOOK ID:<input type="text" name="bid"><br><br>
BOOK NAME:<input type="text" name="name"><br><br>
AUTHOR NAME:<input type="text" name="aname"><br><br>
BOOK PRICE:<input type="text" name="price"><br><br>
<input type="submit" name="submit" value="submit">
</form>

<?php
$conn = mysqli_connect("localhost","root","","mca");
if(!$conn) {
    die("Connection failed: ".mysqli_connect_error());
} else {
    echo "Connection successful!";
}

if(isset($_POST['submit'])) {
    $bid = $_POST["bid"];
    $name = $_POST["name"];
    $aname = $_POST["aname"];
    $price = $_POST["price"];

    $i = "INSERT INTO book(book_id, book_name, author_name, price) VALUES('$bid', '$name', '$aname', '$price')";
    if(mysqli_query($conn, $i)) {
        echo "<br>Inserted";
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}

echo "<h3><u>ALL BOOK DETAILS</u></h3>";

$q = "SELECT * FROM book";
$res = mysqli_query($conn, $q);

if (!$res) {
    die("Query Failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($res) > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>
    <tr>
    <th>Book ID</th>
    <th>Book Name</th>
    <th>Author Name</th>
    <th>Price</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
    <td>".$row['book_id']."</td>
    <td>".$row['book_name']."</td>
    <td>".$row['author_name']."</td>
    <td>".$row['price']."</td>
    </tr>";
}

    echo "</table>";
} else {
    echo "No records in table.";
}

mysqli_close($conn);
?>
</center>
</body>
</html>
