<?php
include "db_connect.php";
if (isset($_GET['id']) && !empty($_GET['id'])){
    $id = $_GET['id'];
    /*select item for delete image*/
    $sql = "SELECT * FROM gallery WHERE id=:id";
    $selectStmt = $pdo->prepare($sql);
    $selectStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $selectStmt->execute();
    $result = $selectStmt->fetch(PDO::FETCH_ASSOC);
    if ($result){
        unlink($result['photo']);
    }

    /*Delete record*/
    $sql = "DELETE FROM gallery WHERE id=:id";
    $deleteStmt = $pdo->prepare($sql);
    $deleteStmt->bindParam(':id', $id, PDO::PARAM_INT);
    if ($deleteStmt->execute()){
        header("location:index.php");
    }

}


?>
