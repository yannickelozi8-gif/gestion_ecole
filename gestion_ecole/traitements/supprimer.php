<?php
include("../config/config.php");
$id = $_GET['id'];
$sql = "DELETE FROM eleves WHERE id=$id";
$conn-> query($sql);
header("Location: ../pages/liste.php");
?>
