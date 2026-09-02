<?php

    require_once "../db.php";

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action     = $_POST['action'] ?? '';
        $material_id = isset($_POST['material_id']) ? intval($_POST['material_id']) : 0;
        $name = !empty($_POST['name']) ? $_POST['name'] : '';
        $count = !empty($_POST['count']) ? $_POST['count'] : 0;
        $price = !empty($_POST['price']) ? $_POST['price'] : 0;

        if($action === 'update') {
            $sql_query = "UPDATE MATERIAL SET 
            NAME = :name,
            COUNT = :count,
            PRICE = :price
            WHERE PK_MATERIAL = :id
            ";

            $stmt = $pdo->prepare( $sql_query);

            $stmt->execute([
                'name' => $name,
                'count' => $count,
                'price' => $price,
                'id' => $material_id
            ]);
        }
        else if ($action === 'create') {
            $sql_query = 'INSERT INTO MATERIAL (NAME, COUNT, PRICE) VALUES (:name, :count, :price)';

            $stmt = $pdo->prepare( $sql_query);

            $stmt->execute([
                'name' => $name,
                'count' => $count,
                'price' => $price
            ]);
        }
        else {
            $sql_query = 'DELETE FROM MATERIAL WHERE PK_MATERIAL = :id ';

            $stmt = $pdo->prepare($sql_query);
            $stmt->execute([
                'id' => $material_id
            ]);
            
        }
    }
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;

?>