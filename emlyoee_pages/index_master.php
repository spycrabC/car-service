<?php

require_once "../check.php";
checkUserRole('Мастер');

require_once '../db.php';

$sql_query = 'SELECT * FROM BOX WHERE FK_STATUS_BOX = 1';
$stmt = $pdo->prepare($sql_query);
$stmt->execute();
$box = $stmt->fetchAll();

$clientCar = '';

$sql_query = 'SELECT * FROM APPLICATION';
$stmt = $pdo->prepare($sql_query);
$stmt->execute();
$app = $stmt->fetchAll();

$sql_query = 'SELECT * FROM EMPLYOEE WHERE FK_POST = 3';
$stmt = $pdo->prepare($sql_query);
$stmt->execute();
$emp = $stmt->fetchAll();

$services_data = $pdo->query('SELECT * FROM SERVICE')->fetchAll(PDO::FETCH_ASSOC);
$materials_data = $pdo->query('SELECT * FROM MATERIAL')->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление договора</title>
    <link rel="stylesheet" href="/styles/emplyoee_styles/master_style.css">
</head>

<body>

    <header>
        <div class="up-menu">
            <a class="left-button" href="../index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">
                    <a href="master_other_pages/repairs.php">Незавершенные ремонты</a>
                    <a href="../other_pages/login.php">Выйти</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <form method="POST" id="form" action="/actions/send_contract.php">
            <h1>Договор</h1>

            <select id="box" name="box" required>
                <option value="">Выберите бокс</option>
                <?php foreach ($box as $boxes): ?>
                    <option value="<?= $boxes['PK_BOX'] ?>"><?= htmlspecialchars($boxes['NAME']) ?></option>
                <?php endforeach; ?>
            </select>

            <select id="application" name="application" required>
                <option value="">Выберите заявку клиента</option>
                <?php foreach ($app as $apps): ?>
                    <option value="<?= $apps['PK_APPLICATION'] ?>"><?= "Заявка на " . $apps['DATE'] ?></option>
                <?php endforeach; ?>
            </select>

            <select id="emplyoee" name="emplyoee" required>
                <option value="">Выберите сотрудника, выполнявшего ремонт</option>
                <?php foreach ($emp as $emps): ?>
                    <option value="<?= $emps['PK_EMPLOYEE'] ?>"><?= htmlspecialchars($emps['SURNAME'] . " " . $emps['NAME']) ?></option>
                <?php endforeach; ?>
            </select>

            <input type="date" id="date" name="date" placeholder="Дата начала ремонта" required>
            <input type="text" id="price" name="price" placeholder="Сумма ремонта (автоподсчет)" readonly required>

            <div style="margin-top: 20px;">
                <h3>Услуги в заказе</h3>
                <table id="services-table" style="width: 100%; margin-bottom: 10px;">
                    <tbody><!-- Сюда JS будет добавлять строки --></tbody>
                </table>
                <button type="button" onclick="addServiceRow()">+ Добавить услугу</button>
            </div>

            <div style="margin-top: 20px; margin-bottom: 20px;">
                <h3>Материалы в заказе</h3>
                <table id="materials-table" style="width: 100%; margin-bottom: 10px;">
                    <tbody><!-- Сюда JS будет добавлять строки --></tbody>
                </table>
                <button type="button" onclick="addMaterialRow()">+ Добавить материал</button>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 15px;">
                <button type="button" onclick="printContract()">Печать / Сохранить в PDF</button>
                <button type="submit" id="add" name="action" value="create">Оформить договор</button>
            </div>
        </form>
    </main>

    <?php include("../footer.php"); ?>

    <script>
        const availableServices = <?= json_encode($services_data) ?>;
        const availableMaterials = <?= json_encode($materials_data) ?>;
    </script>
    <script src="../js/menu_script.js" defer></script>
    <script src="../js/emplyoee_js/master_script.js" defer></script>
</body>

</html>
