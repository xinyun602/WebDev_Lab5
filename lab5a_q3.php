<!DOCTYPE html>
<html>
<head>
    <title>Rectangle Area Calculator</title>
</head>
<body>

<?php
function calculateArea($width, $height) {
    $area = $width * $height;
    return $area;
}


$width = 8;
$height = 4;
$result = calculateArea($width, $height);

echo "<h3>The area of a rectangle with a width of  $width and $height is $result</h3>";
?>

</body>
</html>