<?php
require_once "../db.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $action     = $_POST['action'] ?? '';
    $service_id = $_POST['service_id'] ?? '';

    $name       = $_POST['name'] ?? '';
    $desc       = $_POST['description'] ?? '';
    $price      = $_POST['price'] ?? '';
    $id_cat     = filter_var($_POST['id_cat'] ?? 0, FILTER_VALIDATE_INT);

    
    $image_path = $_POST['old_image_path'] ?? '';

    
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../images/'; 
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid('service_') . '.' . $ext;
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
           
            if (!empty($image_path) && file_exists('../' . $image_path)) {
                unlink('../' . $image_path);
            }
            $image_path = 'images/' . $file_name;
        }
    }

    if ($service_id > 0) {
        if ($action === 'delete') {
            try {
               
                if (!empty($image_path) && file_exists('../' . $image_path)) {
                    unlink('../' . $image_path);
                }

                $sql_del = 'DELETE FROM SERVICE WHERE PK_SERVICE = :id';
                $stmt = $pdo->prepare($sql_del);
                $stmt->execute(['id' => $service_id]);
            } catch (PDOException $e) {
                die("Ошибка удаления: " . $e->getMessage());
            }
        } elseif ($action === 'update') {
            try {
               
                $sql_update = "UPDATE SERVICE 
                               SET NAME = :name, DESCRIPTION = :desc, PRICE = :price, IMAGE_PATH = :image, FK_CATEGORY_SERVICE = :category
                               WHERE PK_SERVICE = :id";
                $stmt = $pdo->prepare($sql_update);
                $stmt->execute([
                    'name'     => $name,
                    'desc'     => $desc,
                    'price'    => $price,
                    'image'    => $image_path,
                    'category' => $id_cat,
                    'id'       => $service_id
                ]);
            } catch (PDOException $e) {
                die("Ошибка обновления: " . $e->getMessage());
            }
        }
    } else {
        try {
            $sql_create = 'INSERT INTO SERVICE (NAME, DESCRIPTION, PRICE, IMAGE_PATH, FK_CATEGORY_SERVICE)
                           VALUES (:name, :desc, :price, :image, :category)';

            $stmt = $pdo->prepare($sql_create);
            $stmt->execute([
                'name'     => $name,
                'desc'     => $desc,
                'price'    => $price,
                'image'    => $image_path,
                'category' => $id_cat
            ]);
        } catch (PDOException $ex) {
            die("Произошла ошибка: " . $ex->getMessage());
        }
    }

  
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>
