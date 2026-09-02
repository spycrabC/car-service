<?php
session_start();
require_once '../db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $box_id  = intval($_POST['box'] ?? 0);
    $app_id  = intval($_POST['application'] ?? 0);
    $emp_id  = intval($_POST['emplyoee'] ?? 0);
    $date    = $_POST['date'] ?? '';
    $price   = floatval($_POST['price'] ?? 0);

    if ($box_id === 0 || $app_id === 0 || $emp_id === 0) {
        die("Ошибка: Заполните все обязательные поля договора.");
    }


    $sql_contract = "INSERT INTO CONTRACT (START_DATE, SUM_REPAIR, FK_BOX, FK_APPLICATION, FK_EMPLYOEE) 
                     VALUES (:start_date, :price, :box_id, :app_id, :emp_id)";
    
    $stmt = $pdo->prepare($sql_contract);
    $stmt->execute([
        'start_date' => $date,
        'price'      => $price,
        'box_id'     => $box_id,
        'app_id'     => $app_id,
        'emp_id'     => $emp_id
    ]);


    $contract_id = $pdo->lastInsertId();

    $sql_update_box = "UPDATE BOX SET FK_STATUS_BOX = 2 WHERE PK_BOX = :box_id";
    $stmt_box = $pdo->prepare($sql_update_box);
    $stmt_box->execute([
        'box_id' => $box_id
    ]);




    if (!empty($_POST['services']) && is_array($_POST['services'])) {
        $services = $_POST['services'];
        $service_counts = isset($_POST['service_counts']) ? $_POST['service_counts'] : [];

        $sql_service = "INSERT INTO SERVICE_PROVIDED (FK_CONTRACT, FK_SERVICE) VALUES (:contract_id, :service_id)";
        $stmt_service = $pdo->prepare($sql_service);

        foreach ($services as $index => $service_id) {
            if (!empty($service_id)) {
                $stmt_service->execute([
                    'contract_id' => $contract_id,
                    'service_id'  => intval($service_id),
                ]);
            }
        }
    }


    if (!empty($_POST['materials']) && is_array($_POST['materials'])) {
        $materials = $_POST['materials'];
        $material_counts = isset($_POST['material_counts']) ? $_POST['material_counts'] : [];

        $sql_material = "INSERT INTO USES_MATERIAL (FK_CONTRACT, FK_MATERIAL, COUNT) VALUES (:contract_id, :material_id, :count)";
        $stmt_material = $pdo->prepare($sql_material);

        foreach ($materials as $index => $material_id) {
            if (!empty($material_id)) {
                $count = isset($material_counts[$index]) ? intval($material_counts[$index]) : 1;

                $stmt_material->execute([
                    'contract_id' => $contract_id,
                    'material_id' => intval($material_id),
                    'count'       => $count
                ]);
            }
        }
    }

    header("Location: /emlyoee_pages/index_master.php");
    exit;
}