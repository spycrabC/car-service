<?php
require_once "../check.php";
checkUserRole('Директор');
require_once "../db.php";

// 1. Получаем материалы
$materials = $pdo->query("SELECT * FROM MATERIAL")->fetchAll(PDO::FETCH_ASSOC);

// 2. Получаем услуги
$services = $pdo->query("SELECT * FROM SERVICE")->fetchAll(PDO::FETCH_ASSOC);

// 3. Получаем договоры с человеческим выводом информации (названия боксов и даты)
$contracts = $pdo->query("
    SELECT CONTRACT.*, BOX.NAME AS BOX_NAME, EMPLYOEE.SURNAME AS EMP_SURNAME 
    FROM CONTRACT 
    LEFT JOIN BOX ON CONTRACT.FK_BOX = BOX.PK_BOX
    LEFT JOIN EMPLYOEE ON CONTRACT.FK_EMPLYOEE = EMPLYOEE.PK_EMPLOYEE
    ORDER BY CONTRACT.PK_CONTRACT DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель Директора</title>
    <link rel="stylesheet" href="/styles/emplyoee_styles/dispacth_style.css">
</head>

<body>

    <header>
        <div class="up-menu">
            <a class="left-button" href="/index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">
                    <a href="../other_pages/login.php">Выйти</a>
                </div>
            </div>
        </div>
    </header>

    <main style="padding: 20px;">
        <h1>Отчет Директора</h1>

        <!-- ТАБЛИЦА МАТЕРИАЛОВ -->
        <h2>Склад материалов</h2>
        <table id="materials" style="width: 100%; margin-bottom: 40px; border-collapse: collapse;">
            <thead>
                <tr style="background: #eee;">
                    <th>Номер материала</th>
                    <th>Название</th>
                    <th>Количество на складе</th>
                    <th>Стоимость (руб.)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($materials)): ?>
                    <tr><td colspan="4" style="text-align:center;">Материалов нет</td></tr>
                <?php else: ?>
                    <?php foreach($materials as $material): ?>
                        <tr>
                            <td><?= $material['PK_MATERIAL'] ?></td>
                            <td><?= htmlspecialchars($material['NAME']) ?></td>
                            <td><?= htmlspecialchars($material['COUNT']) ?></td>
                            <td><?= htmlspecialchars($material['PRICE']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- ТАБЛИЦА УСЛУГ -->
        <h2>Прейскурант услуг</h2>
        <table id="services" style="width: 100%; margin-bottom: 40px; border-collapse: collapse;">
            <thead>
                <tr style="background: #eee;">
                    <th>Номер услуги</th>
                    <th>Название услуги</th>
                    <th>Стоимость (руб.)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($services)): ?>
                    <tr><td colspan="3" style="text-align:center;">Услуг нет</td></tr>
                <?php else: ?>
                    <?php foreach($services as $svc): ?>
                        <tr>
                            <td><?= $svc['PK_SERVICE'] ?></td>
                            <td><?= htmlspecialchars($svc['NAME']) ?></td>
                            <td><?= htmlspecialchars($svc['PRICE']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- ТАБЛИЦА ДОГОВОРОВ -->
        <h2>Заключенные договоры</h2>

        <!-- Блок фильтрации по дате -->
        <div style="margin-bottom: 15px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <label>Дата начала с: <input type="date" id="dateFrom" onchange="filterContracts()"></label>
            <label>по: <input type="date" id="dateTo" onchange="filterContracts()"></label>
            <button type="button" onclick="resetFilter()">Сбросить фильтр</button>
        </div>

        <table id="contracts" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #585858ff;">
                    <th>№ Договора</th>
                    <th>Дата начала</th>
                    <th>Дата окончания</th>
                    <th>Сумма ремонта</th>
                    <th>Бокс</th>
                    <th>Мастер</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($contracts)): ?>
                    <tr class="no-data"><td colspan="6" style="text-align:center;">Договоров пока нет</td></tr>
                <?php else: ?>
                    <?php foreach($contracts as $con): ?>
                        <tr data-start-date="<?= htmlspecialchars($con['START_DATE']) ?>">
                            <td><?= $con['PK_CONTRACT'] ?></td>
                            <td><?= $con['START_DATE'] ?></td>
                            <td><?= $con['END_DATE'] ?? '<span style="color: orange;">В работе</span>' ?></td>
                            <td><?= $con['SUM_REPAIR'] ?> руб.</td>
                            <td><?= htmlspecialchars($con['BOX_NAME'] ?? 'Не указан') ?></td>
                            <td><?= htmlspecialchars($con['EMP_SURNAME'] ?? 'Не назначен') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="noFilterResults" style="display: none;">
                        <td colspan="6" style="text-align:center;">Договоров за выбранный период не найдено</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <button type="button" onclick="printContracts()" style="margin-top: 20px;">Сохранить отчет в PDF</button>
    </main>
                    
    <?php include("../footer.php"); ?>

    <script>
        // Фильтрация договоров по диапазону дат
        function filterContracts() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const rows = document.querySelectorAll('#contracts tbody tr[data-start-date]');
            let visibleCount = 0;

            rows.forEach(row => {
                const startDate = row.getAttribute('data-start-date');
                let show = true;

                if (dateFrom && startDate < dateFrom) {
                    show = false;
                }
                if (dateTo && startDate > dateTo) {
                    show = false;
                }

                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            const emptyRow = document.getElementById('noFilterResults');
            if (emptyRow) {
                emptyRow.style.display = visibleCount === 0 ? '' : 'none';
            }
        }

        // Сброс фильтра
        function resetFilter() {
            document.getElementById('dateFrom').value = '';
            document.getElementById('dateTo').value = '';
            filterContracts();
        }

        // Печать и сохранение в PDF (берет только видимые после фильтрации строки)
        function printContracts() {
            const tableClone = document.getElementById('contracts').cloneNode(true);
            
            // Удаляем из копии для печати скрытые фильтром строки
            tableClone.querySelectorAll('tbody tr').forEach(row => {
                if (row.style.display === 'none') {
                    row.remove();
                }
            });

            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            let periodText = '';
            if (dateFrom || dateTo) {
                periodText = `<p style="text-align:center;">Период: ${dateFrom ? 'с ' + dateFrom : ''} ${dateTo ? 'по ' + dateTo : ''}</p>`;
            }

            const printWindow = window.open('', '', 'width=900,height=700');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Отчет по договорам</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; color: #000; }
                        h1 { text-align: center; margin-bottom: 5px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
                        thead tr { background-color: #eee !important; }
                    </style>
                </head>
                <body>
                    <h1>Заключенные договоры</h1>
                    ${periodText}
                    ${tableClone.outerHTML}
                    <script>
                        window.onload = function() {
                            window.focus();
                            window.print();
                            window.onafterprint = function() {
                                window.close();
                            };
                        };
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        }
    </script>
</body>
</html>
