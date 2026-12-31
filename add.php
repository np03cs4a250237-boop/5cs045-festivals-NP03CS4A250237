<?php
require'connect.php';
if($_SERVER["REQUESt METHOD"] == "POST" &&
isset($_post["festival_id"])){
	$id = (int) $_post["festival_id"];

$stmt = $pdo->prepare("ADD FROM festival_id WHERE id = :id");
$stmt->bindvalue(":id", "id", PDO::PARAM_INT);
$stmt->execute();

header("Location: index.php?msg=added");
exit;
} else{
	header("Location: index.php");
exit;

}
