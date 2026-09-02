<?php

require_once "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $patronymic = trim($_POST['patronymic'] ?? '');
    $phone = trim($_POST['number'] ?? '');

    $model_id = $_POST['model'] ?? '';
    $bodytype_id = $_POST['bodytype'] ?? '';
    $problem = trim($_POST['problem_description'] ?? '');
    $year = trim($_POST['year'] ?? '');

    if (empty($name) || empty($surname) || empty($phone) || empty($model_id) || empty($bodytype_id) || empty($problem)) {
        die("Ошибка: Заполните все поля формы");
    }

    try {
        $pdo->beginTransaction();

        $query_check_client = "SELECT PK_CLIENT FROM CLIENT WHERE PHONE = :phone";

        $stmt_check = $pdo->prepare($query_check_client);
        $stmt_check->execute(['phone' => $phone]);
        $checking_client = $stmt_check->fetch();

        if ($checking_client) {
            $client_id = $checking_client['PK_CLIENT'];
        } else {
            $query_client = "INSERT INTO CLIENT (NAME, SURNAME, PATRONYMIC, PHONE) VALUES(:name, :surname, :patronymic, :phone)";

            $stmt_client = $pdo->prepare($query_client);
            $stmt_client->execute([
                'name' => $name,
                'surname' => $surname,
                'patronymic' => $patronymic,
                'phone' => $phone
            ]);

            $client_id = $pdo->lastInsertId();
        }


        $query_car = "INSERT INTO CAR (FK_CLIENT, FK_MODEL, FK_BODYTYPE, YEAR_RELEASE) VALUES(:client_id, :model_id, :bodytype_id, :year)";

        $stmt_car = $pdo->prepare($query_car);
        $stmt_car->execute([
            'client_id' => $client_id,
            'model_id' => $model_id,
            'bodytype_id' => $bodytype_id,
            'year' => $year
        ]);

        $car_id = $pdo->lastInsertId();

        $query_app = "INSERT INTO APPLICATION (DATE, DESCRIPTION, FK_CAR, FK_STATUS_APPLICATION) VALUES (NOW(), :problem, :car_id, 1)";

        $stmt_app = $pdo->prepare($query_app);
        $stmt_app->execute([
            'problem' => $problem,
            'car_id' => $car_id
        ]);

        $pdo->commit();

        header("Location: /index.php");
exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Системная ошибка при сохранении заявки: " . $e->getMessage());
    }
} else {
    header("Location: /index.php");
exit;
}
