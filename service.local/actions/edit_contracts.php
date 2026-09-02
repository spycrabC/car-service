<?php

require_once "../db.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $id_cont = isset($_POST['id_cont']) ? intval($_POST['id_cont']) : 0; 

    if($action === 'update') {
       $sql_query = "UPDATE CONTRACT SET END_DATE = NOW() WHERE PK_CONTRACT = :id";

        $stmt = $pdo->prepare($sql_query);
        $stmt->execute([
            'id' => $id_cont
        ]);
    }
}
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>