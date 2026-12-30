<?php
require 'connect.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST'){


    $movieID = $_POST['movieID'];


    // Delete related ratings first
    $sql = "DELETE FROM ratings WHERE movieID = :movieID";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        ':movieID' => $movieID
    ]);


    // Delete the movie
    $sql = "DELETE FROM movies WHERE movieID = :movieID";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        ':movieID' => $movieID
    ]);


    header("Location: index.php");
    exit();
}
?>