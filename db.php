<?php
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $name = 'anno';
    $link = mysqli_connect($host, $user, $pass, $name);
    mysqli_query($link, "SET NAMES 'utf8'");

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $query = "SELECT * FROM ann_ships WHERE id = $id";
        $result = mysqli_query($link, $query);
        $ship = mysqli_fetch_assoc($result);
        
        header('Content-Type: application/json');
        echo json_encode($ship);
        exit;
    }

	$query_territories = 'SELECT * FROM territories';
	$result_territories = mysqli_query($link, $query_territories);
	$territories = mysqli_fetch_all($result_territories, MYSQLI_ASSOC);
?>