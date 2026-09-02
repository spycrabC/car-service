<?php

require_once "../../check.php";
checkUserRole('Мастер');

require_once '../../db.php';


    $sql_query = 'SELECT * FROM CONTRACT WHERE END_DATE IS NULL';   

    $stmt = $pdo->prepare($sql_query);
    $stmt->execute();

    $contracts =  $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявки</title>
    <link rel="stylesheet" href="/styles/emplyoee_styles/master_style.css">
</head>

<body>

    <header>
        <div class="up-menu">
            <a class="left-button" href="../index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">

                    <a href="../index_master.php">Договор</a>
                    <a href="../../other_pages/login.php">Выйти</a>
                    
                </div>
            </div>
        </div>
    </header>
    <main>
         <table class="admin-table">
                <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Дата начала ремонта</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($contracts as $contract):
                        $id_cont = $contract['PK_CONTRACT'];
                        $start_date = $contract['START_DATE'];
                    
                    ?>
                    <tr onclick="masterform(<?= $id_cont  ?>)">
                        <td>
                            <?= $id_cont ?>
                        </td>

                        <td>
                            <?= $start_date ?>
                        </td>
                    </tr>
                    <?php
                    endforeach;
                    ?>
                </tbody>
            </table>
        <form class="adminmenu" method="POST"  action="/actions/edit_contracts.php">

            <input type="hidden" id="id_cont" name="id_cont">
            <button type="submit" id="edit" name="action" value="update">Завершить ремонт</button>
        
        </form>
            
    </main>
                    
    <?php
        include("../../footer.php");
    ?>
    <script src="../../js/menu_script.js" defer></script>
    <script src="../../js/emplyoee_js/master_script.js" defer></script>
</body>

</html>