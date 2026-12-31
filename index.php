<?php
require __DIR__ . '/connect.php';

If ($_SERVER['REQUEST_METHOD'] == 'POST'){

$hotel_name = $_POST['hotel_name'];
$price =$_POST['price'];
$city_id = $_POST['city_id'];


$sql = 'INSERT INTO exam_hotel (hotel_name , price , city_id)
       Values(:hotel_name ,:price , :city_id)';


  $stmt = $pdo -> prepare($sql);

  $stmt ->bindparam(':hotel_name',$hotel_name);
  $stmt -> bindparam(':price', $price);
  $stmt ->bindparam(':city_id',$city_id);
 
  $stmt -> execute();

  echo"Hotel added successfully";

}

$stmt = $pdo -> prepare(
		'SELECT hotel_name, price , city_name 
		FROM exam
		ORDER by city_name DESC');

$stmt -> execute();

$exam =$stmt -> fetchall();

?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="style.css">
<title>exam</title>
</head>
<body>
<div class="hotel">
<h1>Hotels</h1>
<form method = 'Post'>
  <label for="hotel_name">hotel_name:</label><br>
  <input type="text" id="fname" name="fname"><br>

  <label for="price">price</label><br>
  <input type="number" id="lname" name="lname"><br>

  <label for="city_id">city_id</label><br>
  <input type="number" id="lname" name="lname"><br>

  <input type="submit" value="Submit">
  

</form>
</div>
</body>
</html>

<?php

foreach ($exam as $h) {

	echo htmlspecialchars($h['hotel_name']);
	echo htmlspecialchars($h['price']);
	echo htmlspecialchars($h['city_name']);
}

?>