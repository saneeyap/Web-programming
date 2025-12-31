<html>
<head>
    <title>Student Names</title>
</head>
<body>
<center>
    <h1>Student List</h1>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="student_names">
            Enter student names in format 'Name:rollNumber' separated by comma:
        </label>
        <br><br>
        <input type="text"
               style="width: 300px; height: 50px;"
               name="student_names"
               id="student_names"
               required>
        <br><br>
        <button type="submit">Submit</button>
    </form>

    <?php
    $studentNames = array();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $namesInput = $_POST["student_names"];
        $students = explode(",", $namesInput);

        foreach ($students as $student) {
            list($name, $rollNumber) = explode(":", $student);
            $studentNames[trim($rollNumber)] = trim($name);
        }
    }

    echo "<h3>Student Names using print_r</h3>";
    print_r($studentNames);

    asort($studentNames);
    echo "<h3>Student Names in Ascending Order based on Values</h3>";
    print_r($studentNames);

    arsort($studentNames);
    echo "<h3>Student Names in Descending Order based on Values</h3>";
    print_r($studentNames);
    ?>
</center>
</body>
</html>
