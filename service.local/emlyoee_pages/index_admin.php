<?php

require_once "../check.php";
checkUserRole('Администратор');

require_once "../db.php";

$sqlapp = 'SELECT APPLICATION.*, CAR.*, STATUS_APPLICATION.*, 
    APPLICATION.FK_EMPLYOEE AS app_emp_id,
    APPLICATION.FK_CAR AS app_car_id,
    APPLICATION.FK_STATUS_APPLICATION AS app_status_id,
    EMPLYOEE.NAME AS employee_name, EMPLYOEE.SURNAME AS employee_surname, 
    MARK.NAME AS MARKNAME, MODEL.NAME AS NAMEMODEL 
    FROM APPLICATION
    LEFT JOIN EMPLYOEE ON APPLICATION.FK_EMPLYOEE = EMPLYOEE.PK_EMPLOYEE
    LEFT JOIN CAR ON APPLICATION.FK_CAR = CAR.PK_CAR
    LEFT JOIN STATUS_APPLICATION ON APPLICATION.FK_STATUS_APPLICATION = STATUS_APPLICATION.PK_STATUS_APPLICATION
    LEFT JOIN MODEL ON CAR.FK_MODEL = MODEL.PK_MODEL
    LEFT JOIN MARK ON MODEL.FK_MARK = MARK.PK_MARK
    ';
$stmt = $pdo->prepare($sqlapp);
$stmt->execute();
$app = $stmt->fetchAll();


$employees = $pdo->query("SELECT PK_EMPLOYEE, NAME, SURNAME FROM EMPLYOEE")->fetchAll();


$statuses = $pdo->query("SELECT PK_STATUS_APPLICATION, NAME FROM STATUS_APPLICATION")->fetchAll();

$cars = $pdo->query("SELECT CAR.PK_CAR, MARK.NAME AS mark, MODEL.NAME AS model FROM CAR
    JOIN MODEL ON CAR.FK_MODEL = MODEL.PK_MODEL
    JOIN MARK ON MODEL.FK_MARK = MARK.PK_MARK
    ")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявки</title>
    <link rel="stylesheet" href="/styles/emplyoee_styles/admin_style.css">
</head>

<body>

    <header>
        <div class="up-menu">
            <a class="left-button" href="../index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">
                    
                    <a href="admin_other_pages/users.php">Учетные записи</a>
                    <a href="admin_other_pages/services.php">Услуги</a>
                    <a href="admin_other_pages/contracts.php">Договоры</a>
                    <a href="../other_pages/login.php">Выйти</a>
                </div>
            </div>
        </div>
    </header>
    <main>
        <div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Дата</th>
                        <th>Описание</th>
                        <th>Имя сотрудника</th>
                        <th style="padding: 10px;">Фамилия сотрудника</th>
                        <th>Марка</th>
                        <th>Модель</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($app as $apps):
                        $id_app = htmlspecialchars($apps['PK_APPLICATION']);
                        $date_app = htmlspecialchars($apps['DATE']);
                        $desc = htmlspecialchars($apps['DESCRIPTION']);
                        $emplyoename = htmlspecialchars($apps['employee_name']);
                        $emplyoesurname = htmlspecialchars($apps['employee_surname']);
                        $carmark = htmlspecialchars($apps['MARKNAME']);
                        $carmodel = htmlspecialchars($apps['NAMEMODEL']);
                        $status = htmlspecialchars($apps['NAME']);

                    ?>
                        <tr onclick="adminform(
                    '<?= $id_app ?>', 
                    '<?= htmlspecialchars($apps['DATE']) ?>', 
                    '<?= htmlspecialchars($apps['DESCRIPTION']) ?>', 
                    '<?= htmlspecialchars($apps['app_emp_id']) ?>', 
                    '<?= htmlspecialchars($apps['app_car_id']) ?>', 
                    '<?= htmlspecialchars($apps['app_status_id']) ?>'
                )">

                            <td><?= $id_app ?></td>
                            <td><?= $date_app ?></td>
                            <td><?= $desc ?></td>
                            <td><?= $emplyoename ?></td>
                            <td><?= $emplyoesurname ?></td>
                            <td><?= $carmark ?></td>
                            <td><?= $carmodel ?></td>
                            <td><?= $status ?></td>
                        </tr>
                    <?php
                        endforeach;
                    ?>
                </tbody>
            </table>

        </div>
        <form class="adminmenu" method="POST" action="../actions/hundle_application.php">
            <input type="hidden" id="app_id" name="app_id">
            <input id="date" name="date">
            <select id="name" name="name">
                <option value="">Выберите сотрудника</option>
                <?php foreach ($employees as $emp): ?>

                    <option value="<?= $emp['PK_EMPLOYEE'] ?>"><?= htmlspecialchars($emp['NAME'] . ' ' . $emp['SURNAME']) ?></option>
                <?php endforeach ?>
            </select>
            <select id="car" name="car">
                <option value="">Выберите авто</option>

                <?php foreach ($cars as $car): ?>

                    <option value="<?= $car['PK_CAR'] ?>"><?= htmlspecialchars($car['mark'] . ' ' . $car['model']) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="status" name="status">
                <option value="">Выберите заявку</option>
                <?php foreach ($statuses as $sts): ?>
                    <option value="<?= $sts['PK_STATUS_APPLICATION'] ?>"><?= htmlspecialchars($sts['NAME']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" id="delete" value="delete" onclick="return confirm('Вы уверены, что хотите удалить заявку?')" name="action">Удалить</button>
            <button type="submit" id="edit" name="action" value="update">Изменить</button>
        </form>
    </main>

    <?php
    include("../footer.php");
    ?>
    <script src="../js/menu_script.js" defer></script>
    <script src="../js/emplyoee_js/app_click.js" defer></script>
</body>

</html>