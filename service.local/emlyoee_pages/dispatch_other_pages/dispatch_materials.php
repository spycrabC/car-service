<?php

require_once "../../check.php";
checkUserRole('Диспетчер');

    require_once "../../db.php";

    $materials = $pdo->query("SELECT * FROM MATERIAL")->fetchAll(PDO::FETCH_ASSOC);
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
            <a class="left-button" href="/index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">

                    <a href="../index_dispatch.php">Заявки</a>
                    <a href="../other_pages/login.php">Выйти</a>
                    
                </div>
            </div>
        </div>
    </header>
    <main>
         <table id="clients">

            <thead>
                <tr>
                    <th>Номер материала</th>
                    <th>Название</th>
                    <th>Количество</th>
                    <th>Стоимость</th>
                </tr>
            </thead>

            <tbody id="orders-list">
    <?php foreach($materials as $material): ?>
         <tr onclick="adminform('<?= $material['PK_MATERIAL'] ?>', '<?= htmlspecialchars($material['NAME'], ENT_QUOTES) ?>', '<?= htmlspecialchars($material['COUNT'], ENT_QUOTES) ?>', '<?= htmlspecialchars($material['PRICE'], ENT_QUOTES) ?>')">
            <td><?= $material['PK_MATERIAL'] ?></td>
            <td><?= htmlspecialchars($material['NAME']) ?></td>
            <td><?= htmlspecialchars($material['COUNT']) ?></td>
            <td><?= htmlspecialchars($material['PRICE']) ?></td>
        </tr>
    <?php endforeach; ?>
</tbody>
        </table>
         <form class="adminmenu" id="admin" method="POST" action="/actions/hundle_materials.php">
            <input type="hidden" id="material_id" name="material_id" >
            <input id="name" name="name" required>
            <input type="number" min="0" id="count" name="count" required>
            <input id="price" name="price" required>
            
            <button type="submit" id="edit" name="action" value="update">Изменить</button>
            <button type="submit" id="add" name="action" value="create">Добавить</button>
            <button type="submit" id="delete" name="action" value="delete">Удалить</button>
        </form>
    </main>
                    
    <?php
        include("../../footer.php");
    ?>
    <script src="/js/menu_script.js" defer></script>
    <script src="../../js/emplyoee_js/dispatch_script2.js" defer></script>
</body>

</html>