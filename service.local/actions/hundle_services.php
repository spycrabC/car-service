<?php
    require_once "../db.php";
    
    if($_SERVER['REQUEST_METHOD'] === "POST" ) 
    {

        $action     = $_POST['action'] ?? '';
        $service_id    = $_POST['service_id'] ?? '';

        $name    = $_POST['name'] ?? '';
        $desc       = $_POST['description'] ?? '';
        $patronymic = $_POST['patronymic'] ?? '';
        $price      = $_POST['price'] ?? '';
        $image_path   = $_POST['image_path'] ?? '';
        $id_cat    = filter_var($_POST['id_cat'] ?? 0, FILTER_VALIDATE_INT);

         if($service_id > 0) 
            {
            if($action === 'delete') {
                try {
                      $sql_del = 'DELETE FROM SERVICE WHERE PK_SERVICE = :id ';
                $stmt = $pdo->prepare($sql_del);
                $stmt->execute(['id' => $service_id]);
                }
                catch (PDOException $e) {
                    die("Ошибка удаления: " . $e->getMessage());
                }
              

            }
            elseif ($action === 'update') {

                    $sql_update = "UPDATE SERVICE SET NAME = :name, PRICE = :price, IMAGE_PATH = :image, FK_CATEGORY_SERVICE = :category
                    WHERE PK_EMPLOYEE = :id";
                    $stmt = $pdo->prepare($sql_update);
                    $stmt->execute([
                        'name' => $name,
                        'price' => $price,
                        'image' => $image_path,
                        'category' => $id_cat
                    ]);
                }
            }
            else {




                try {
                    $sql_create = 'INSERT INTO SERVICE (NAME, DESCRIPTION, PRICE, IMAGE_PATH, FK_CATEGORY_SERVICE)
                    VALUES(:name, :desc, :price, :image, :category)';

                    $stmt = $pdo->prepare( $sql_create);
                    $stmt->execute([
                        'name' => $name,
                        'desc' => $desc,
                        'price' => $price,
                        'image' => $image_path,
                        'category' => $id_cat,
                    ]);
                }
                catch(PDOException $ex) {
                    die("Произошла ошибка " . $ex);
                }
            }
        
    }

    
?>