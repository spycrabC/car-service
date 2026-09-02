<?php
require_once "../db.php";

$status_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $phone_from_form = $_POST['number'] ?? '';
    $surname_from_form = $_POST['surname'] ?? '';

    if (!empty($phone_from_form)) {

        $sql_query = 'SELECT *, STATUS_APPLICATION.NAME FROM APPLICATION
            LEFT JOIN CAR ON APPLICATION.FK_CAR = CAR.PK_CAR
            LEFT JOIN CLIENT ON CAR.FK_CLIENT = CLIENT.PK_CLIENT
            LEFT JOIN STATUS_APPLICATION ON APPLICATION.FK_STATUS_APPLICATION = STATUS_APPLICATION.PK_STATUS_APPLICATION
            WHERE CLIENT.PHONE = :phone AND CLIENT.SURNAME = :surname
            ';
        $stmt = $pdo->prepare($sql_query);
        $stmt->execute([
                'phone' => $phone_from_form,
                'surname' => $surname_from_form
            ]);
        $result = $stmt->fetch();

        if ($result) {
            if ($result['NAME'] === "Принято") {
                $status_message = "Статус вашей заявки: " . $result['NAME'] . "." . " <br> Дата вашего приема:  " . $result['DATE_CHECK'];
            } else {
                $status_message = "Статус вашей заявки: " . $result['NAME'];
            }
        } else {
            $status_message = "Заявка с таким номером не найдена";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статус заявки</title>
    <link rel="stylesheet" href="../styles/other_styles/style_status.css">
</head>

<body>
    <header>
        <div class="up-menu">
            <a class="left-button" href="../index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">
                    <a href="login.php">Авторизоваться</a>
                    <a href="status_application.php">Узнать статус заявки</a>
                </div>
            </div>
        </div>
    </header>
    <main>

        <form method="POST">
            <label for="surname">Ваша фамилия</label>
            <input id="surname" name="surname" type="text" required>

            <label for="number">Ваш номер телефона</label>
            <input id="number" type="text" name="number" required>

            <button type="submit">Проверить статус</button>
        </form>
        <?php if (!empty($status_message)): ?>
            <div class="model-overlay" id="statusModal">
                <p class="modal-text"><?php echo $status_message; ?></p>
                <button class="modal-btn" onclick="document.getElementById('statusModal').remove()">ОК</button>
            </div>
        <?php endif; ?>

    </main>

    <?php
    include("../footer.php");
    ?>
    <script src="../js/menu_script.js" defer></script>
</body>

</html>