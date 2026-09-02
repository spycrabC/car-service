<?php

require_once "../db.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_contract = isset($_POST['contract_id']) ? intval($_POST['contract_id']) : 0;
    $id_box = isset($_POST['box_id']) ? intval($_POST['box_id']) : 0;
    $id_emp = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : 0;
    $id_app = isset($_POST['application_id']) ? intval($_POST['application_id']) : 0;
    $date_start = !empty($_POST['date_start']) ? $_POST['date_start'] : '';
    $date_end = !empty($_POST['date_end']) ? $_POST['date_end'] : '';
    $action = $_POST['action'] ?? '';
        try {
            if($action === 'update') {


                $sql_query = 
                "UPDATE CONTRACT SET
                DATE_START = :date_start,
                END_DATE = :date_end,
                FK_BOX = :id_box,
                FK_APPLICATION = :id_app,
                FK_EMPLYOEE = :id_emp
                WHERE PK_CONTRACT = :id_contract
                ";

                $stmt = $pdo->prepare($sql_query);
                $stmt->execute([
                    'date_start' => $date_start,
                    'date_end' => $date_end,
                    'id_box' => $id_box,
                    'id_app' => $id_app,
                    'id_emp' => $id_emp,
            ]);

            }
            else if($action === 'create') {

                 $sql_query = 
                "INSERT INTO CONTRACT 
                (DATE_START, END_DATE, FK_BOX, FK_APPLICATION, FK_EMPLYOEE) 
                VALUES(:date_start, :date_end, :id_box,  :id_app, :id_emp) ";

                $stmt = $pdo->prepare($sql_query);
                $stmt->execute([
                    'date_start' => $date_start,
                    'date_end' => $date_end,
                    'id_box' => $id_box,
                    'id_app' => $id_app,
                    'id_emp' => $id_emp,
                ]);

            }
            else if ($action === 'delete') {
                $sql_query = "DELETE FROM CONTRACT WHERE PK_CONTRACT = :id_contract";
                $stmt = $pdo->prepare($sql_query);
                $stmt->execute([
                    'id_contract' => $id_contract,
                ]);
            }
        }
        catch (PDOException $e) {
             die("Ошибка базы данных: " . $e->getMessage());
        }
       
    }


header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>