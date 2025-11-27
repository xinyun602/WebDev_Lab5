<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5A Q1</title>
</head>
<body>
    <?php 
        $name = "Tee Xin Yun";
        $matric = "A1230274";
        $course = "Computer Science";
        $year = "3";
        $address = "8, Jalan Mangga, Taman Maju,86400, Parit Raja, Johor";
    ?>

    <table border="1" cellpadding="5">
        <tr><td>Name</td><td><?php echo $name; ?></td></tr>
        <tr><td>Matric Number</td><td><?php echo $matric; ?></td></tr>
        <tr><td>Course</td><td><?php echo $course; ?></td></tr>
        <tr><td>Year of Study</td><td><?php echo $year; ?></td></tr>
        <tr><td>Address</td><td><?php echo $address; ?></td></tr>
    </table>
</body>
</html>
