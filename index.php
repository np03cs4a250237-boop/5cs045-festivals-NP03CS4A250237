<?php
require'connect.php';

$message = "";
if (isset($_GET["msg"])){
	if($_GET["msg"] == "added"){
		$message = "Festival added successfully.";
	}
}

$sql = "SELECT exam_festivals.*, exam_cities.city_name
FROM exam_festivals
JOIN exam_cities ON exam_festivals.city_id=exam_cities.city_id
OORDER BY exam_festivals.festival_id";
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Festivals</title>
	<link rel="stylesheet" href="style.css">
</head>
<h1>Festivals</h1>


<form>
  <label for="festival_name">Festival name:</label><br>
  <input type="text" id="festival_name" name="festival_name"><br>
  <label for="days">Days:</label><br>
  <input type="number" id="days" name="days"><br>
   <label for="city_id">City Id:</label><br>
  <input type="number" id="city_id" name="city_id">
  <button type="submit">Enter</button>

</form>

<table>
	<tr>
		<th>festival_name</th>
		<th>days</th>
		<th>city_name</th>
	</tr>
	
		 <tr>
    <td>Dashain</td>
    <td>21</td>
    <td>Kathmandu</td>
  </tr>
  <tr>
    <td>Tihar</td>
    <td>5</td>
    <td>Pokhara</td>
  </tr>
   <tr>
    <td>Teej</td>
    <td>2</td>
    <td>Chitwan</td>
  </tr>

</table>

<body>

</body>
</html>