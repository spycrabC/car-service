<?php

require_once "../check.php";
checkUserRole('Диспетчер');

require_once '../db.php';

$employees = $pdo->query("SELECT * FROM EMPLYOEE WHERE FK_POST = 2")->fetchAll(PDO::FETCH_ASSOC);


$cars = $pdo->query("SELECT CAR.PK_CAR, MARK.NAME AS mark, MODEL.NAME AS model FROM CAR JOIN MODEL ON CAR.FK_MODEL = MODEL.PK_MODEL JOIN MARK ON MODEL.FK_MARK = MARK.PK_MARK")->fetchAll(PDO::FETCH_ASSOC);

$statuses = $pdo->query("SELECT PK_STATUS_APPLICATION, NAME FROM STATUS_APPLICATION")->fetchAll(PDO::FETCH_ASSOC);

$clients = $pdo->query('SELECT * FROM CLIENT')->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявки</title>
    <link rel="stylesheet" href="/styles/emplyoee_styles/dispacth_style.css">
</head>

<body>

    <header>
        <div class="up-menu">
            <a class="left-button" href="../index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">

                    <a href="dispatch_other_pages/dispatch_materials.php">Материалы</a>
                    <a href="../other_pages/login.php">Выйти</a>
                    
                </div>
            </div>
        </div>
    </header>
    <main>
        <h1>Заявки</h1>
      <table id="orders-table">

            <thead>
                <tr>
                    <th>Номер заявки</th>
                    <th>Дата подачи</th>
                    <th>Описание</th>
                    <th>Сотрудник</th>
                    <th>Автомобиль</th>
                    <th>Статус заявки</th>
                    <th>Дата проверки</th>
                </tr>
            </thead>

            <tbody id="orders-list">
                <tr>
                    <td colspan="7" style="text-align: center; color: #888;">Загрузка заявок...</td>
                </tr>
            </tbody>
        </table>

        <form class="adminmenu" method="POST" action="../actions/hundle_application.php">
            <input type="hidden" id="app_id" name="app_id">
            <input style="display: none;" id="date" name="date">
            <select id="name" name="name" required>
                <option value="">Выберите сотрудника</option>
                <?php foreach ($employees as $emp): ?>

                    <option value="<?= $emp['PK_EMPLOYEE'] ?>"><?= htmlspecialchars($emp['NAME'] . ' ' . $emp['SURNAME']) ?></option>
                <?php endforeach ?>
            </select>
            <select  style="display: none;" id="car" name="car">
                <option value="">Выберите авто</option>

                <?php foreach ($cars as $car): ?>

                    <option value="<?= $car['PK_CAR'] ?>"><?= htmlspecialchars($car['mark'] . ' ' . $car['model']) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="status" name="status" required>
                <option value="">Выберите статус заявки</option>
                <?php foreach ($statuses as $sts): ?>
                    <option value="<?= $sts['PK_STATUS_APPLICATION'] ?>"><?= htmlspecialchars($sts['NAME']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="datetime-local" name="date" id="date" required>
            <button type="submit" id="edit" name="action" value="update">Изменить</button>
        </form>
        <h1>Клиенты</h1>
        <table id="clients">

            <thead>
                <tr>
                    <th>Номер Клиента</th>
                    <th>Фамилияи</th>
                    <th>Имя</th>
                    <th>Отчество</th>
                    <th>Номер телефона</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($clients as $client): ?>
                    <tr>
                        <td><?= $client['PK_CLIENT'] ?></td>
                        <td><?= $client['SURNAME'] ?></td>
                        <td><?= $client['NAME'] ?></td>
                        <td><?= $client['PATRONYMIC'] ?></td>
                        <td><?= $client['PHONE'] ?></td>
                            </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
                    
    <?php
    include("../footer.php");
    ?>
    <script src="../js/menu_script.js" defer></script>
    <script src="../js/emplyoee_js/dispatch_script.js" defer></script>
</body>

</html>