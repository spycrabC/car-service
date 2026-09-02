<?php

require_once "../../check.php";
checkUserRole('Администратор');


require_once "../../db.php";

// 1. Запрос договоров с псевдонимами для совпадающих имён полей (NAME)
$sql_query = 'SELECT *, BOX.NAME AS BOX_NAME, EMPLYOEE.NAME AS EMPLYOEE_NAME FROM CONTRACT
JOIN BOX ON CONTRACT.FK_BOX = BOX.PK_BOX
JOIN APPLICATION ON CONTRACT.FK_APPLICATION = APPLICATION.PK_APPLICATION
JOIN EMPLYOEE ON CONTRACT.FK_EMPLYOEE = EMPLYOEE.PK_EMPLOYEE';

$stmt = $pdo->prepare($sql_query);
$stmt->execute();
$contracts_list = $stmt->fetchAll();

// 2. ЗАГРУЗКА ДАННЫХ ДЛЯ ВЫПАДАЮЩИХ СПИСКОВ (Новый блок)
$boxes = $pdo->query('SELECT PK_BOX, NAME FROM BOX')->fetchAll();
$employees = $pdo->query('SELECT PK_EMPLOYEE, NAME FROM EMPLYOEE')->fetchAll();
$applications = $pdo->query('SELECT PK_APPLICATION FROM APPLICATION')->fetchAll();

// Настройка категорий (оставлено из вашего кода)
$category = $category ?? []; 

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Договоры</title>
    <link rel="stylesheet" href="/styles/emplyoee_styles/admin_style.css">
</head>

<body>
    <header>
        <div class="up-menu">
            <a class="left-button" href="/index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">
                    <a href="users.php">Учетные записи</a>
                    <a href="../index_admin.php">Заявки</a>
                    <a href="services.php">Услуги</a>
                    <a href="/other_pages/login.php">Выйти</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>Номер</th>
                    <th>Бокс</th>
                    <th>Сотрудник</th>
                    <th>Заявка</th>
                    <th>Дата начала</th>
                    <th>Дата конца</th>
                </tr>
            </thead>

            <tbody>
                <?php
                foreach ($contracts_list as $contract):
                    $contract_id = htmlspecialchars($contract['PK_CONTRACT']);
                    $box_id = htmlspecialchars($contract['FK_BOX']); // Передаем ID для JS
                    $employee_id = htmlspecialchars($contract['FK_EMPLYOEE']); // Передаем ID для JS
                    $application_id = htmlspecialchars($contract['FK_APPLICATION']);
                    
                    $box_name = htmlspecialchars($contract['BOX_NAME']); 
                    $employee_name = htmlspecialchars($contract['EMPLYOEE_NAME']); 
                    
                    $date_start = htmlspecialchars($contract['START_DATE'] ?? '—'); 
                    $date_end = htmlspecialchars($contract['END_DATE'] ?? '—');
                ?>
                    <!-- В функцию AdminService теперь передаются ID внешних ключей, а не их имена -->
                    <tr onclick="AdminContacts('<?= $contract_id ?>', 
                    '<?= $box_id ?>', 
                    '<?= $employee_id ?>', 
                    '<?= $application_id ?>', 
                    '<?= $date_start ?>', 
                    '<?= $date_end ?>'
                )">
                        <td><?= $contract_id ?></td>
                        <td><?= $box_name ?></td>
                        <td><?= $employee_name ?></td>
                        <td><?= $application_id ?></td>
                        <td><?= $date_start ?></td>
                        <td><?= $date_end ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Обновленная форма с выпадающими списками вместо старых инпутов -->
        <form method="POST" class="adminmenu" action="/actions/hundle_contracts.php">

            <!-- Скрытое поле для ID договора/услуги -->
            <input type="hidden" id="contract_id" name="contract_id" value="">

            <!-- Выпадающий список Боксов -->
            <select id="box_id" name="box_id">
                <option value="">Выберите бокс</option>
                <?php foreach ($boxes as $box): ?>
                    <option value="<?= htmlspecialchars($box['PK_BOX']) ?>">
                        <?= htmlspecialchars($box['NAME']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Выпадающий список Сотрудников -->
            <select id="employee_id" name="employee_id">
                <option value="">Выберите сотрудника</option>
                <?php foreach ($employees as $emp): ?>
                    <option value="<?= htmlspecialchars($emp['PK_EMPLOYEE']) ?>">
                        <?= htmlspecialchars($emp['NAME']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Выпадающий список Заявок -->
            <select id="application_id" name="application_id">
                <option value="">Выберите заявку</option>
                <?php foreach ($applications as $app): ?>
                    <option value="<?= htmlspecialchars($app['PK_APPLICATION']) ?>">
                        Заявка №<?= htmlspecialchars($app['PK_APPLICATION']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="date" id="date_start" name="date_start" placeholder="Дата начала">
            <input type="date" id="date_end" name="date_end" placeholder="Дата конца">

            <button type="submit" name="action" value="update">Изменить</button>
            <button type="submit" name="action" value="delete" onclick="return confirm('Вы уверены, что хотите удалить услугу?')">Удалить</button>
            <button type="submit" name="action" value="create">Добавить договор</button>
            
        </form>
    </main>

    <?php include("../../footer.php"); ?>
    <script src="../../js/menu_script.js" defer></script>
    <script src="../../js/emplyoee_js/app_click.js" defer></script>
</body>

</html>