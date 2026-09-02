<?php

require_once "../db.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $app_id = isset($_POST['app_id']) ? intval($_POST['app_id']) : 0;
    $action = isset($_POST['action']) ? $_POST['action'] : '';


    //Удаление
    if ($app_id > 0) {
        if ($action === 'delete') {
            try {
                $sql = 'DELETE FROM APPLICATION WHERE PK_APPLICATION =:id';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':id' => $app_id]);
            } catch (PDOException $e) {
                die("Ошибка удаления: " . $e->getMessage());
            }
        } //изменение
               elseif ($action === 'update') {
            $date = isset($_POST['date']) ? $_POST['date'] : null;
            $emlploye_id = !empty($_POST['name']) ? intval($_POST['name']) : null;
            $car_id = !empty($_POST['car']) ? intval($_POST['car']) : null;
            
            // ИСПРАВЛЕНО: убрали лишние квадратные скобки [...]
            $status_id = !empty($_POST['status']) ? intval($_POST['status']) : null;
            
            // Получаем текущее время для даты проверки
            $current_time = !empty($_POST['date']) ? $_POST['date'] : null;

            try {
                // ИСПРАВЛЕНО: Добавлена запятая перед DATE_CHECK и плейсхолдер переименован в :check_date
                $sql = "UPDATE APPLICATION SET
                        `DATE` = :date,
                        FK_EMPLYOEE = :emp,
                        FK_CAR = :car,
                        FK_STATUS_APPLICATION = :status,
                        DATE_CHECK = :check_date
                        WHERE PK_APPLICATION = :id";
                        
                $stmt = $pdo->prepare($sql);
                
                // ИСПРАВЛЕНО: Каждому плейсхолдеру соответствует свой уникальный ключ в массиве
                $stmt->execute([
                    ':date' => $date,
                    ':emp' => $emlploye_id,
                    ':car' => $car_id,
                    ':status' => $status_id,
                    ':check_date' => $current_time, 
                    ':id' => $app_id
                ]);
            } catch (PDOException $e) {
                die("Ошибка обновления: " . $e->getMessage());
            }
        }
    }
}
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
