<?php
require_once "../../check.php";
checkUserRole('Администратор');
require_once "../../db.php";

$sql_query = 'SELECT *, EMPLYOEE.NAME AS EMP_NAME, POST.NAME AS POST_NAME  FROM EMPLYOEE
    JOIN POST ON EMPLYOEE.FK_POST = POST.PK_POST
    ';
$stmt = $pdo->prepare($sql_query);
$stmt->execute();
$users = $stmt->fetchAll();

$posts = $pdo->query("SELECT PK_POST, NAME FROM POST")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учетные записи</title>
    <link rel="stylesheet" href="/styles/emplyoee_styles/admin_style.css">
</head>

<body>
    <header>
        <div class="up-menu">
            <a class="left-button" href="/index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">

                    <a href="../index_admin.php">Заявки</a>
                    <a href="services.php">Услуги</a>
                    <a href="contracts.php">Договоры</a>
                    <a href="/other_pages/login.php">Выйти</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>
                        Номер
                    </th>
                    <th>
                        Фамилия
                    </th>
                    <th>
                        Имя
                    </th>
                    <th>
                        Отчество
                    </th>
                    <th>
                        Логин
                    </th>
                    <th>
                        Должность
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php
                foreach ($users as $user):
                    $user_id = htmlspecialchars($user['PK_EMPLOYEE']);
                    $surname = htmlspecialchars($user['SURNAME']);
                    $nameemp = htmlspecialchars($user['EMP_NAME']);
                    $patron = htmlspecialchars($user['PATRONYMIC']);
                    $login = htmlspecialchars($user['LOGIN']);
                    $post_id = htmlspecialchars($user['FK_POST']);
                    $namepost = htmlspecialchars($user['POST_NAME']);


                ?>

                    <tr onclick="adminformuser('<?= $user_id ?>', 
                    '<?= $surname ?>', 
                    '<?= $nameemp ?>', 
                    '<?= $patron ?>', 
                    '<?= $login ?>', 
                    '<?= $post_id ?>'
                )">

                        <td>
                            <?= $user_id ?>
                        </td>

                        <td>
                            <?= $surname ?>
                        </td>

                        <td>
                            <?= $nameemp ?>
                        </td>

                        <td>
                            <?= $patron ?>
                        </td>

                        <td>
                            <?= $login ?>
                        </td>

                        <td>
                            <?= $namepost ?>
                        </td>
                    </tr>
                <?php
                endforeach;
                ?>


            </tbody>
        </table>
        
        <form method="POST" class="adminmenu" action="/actions/hundle_users.php">

            <input type="hidden" id="user_id" name="user_id">

            <input id="surname" name="surname" placeholder="Фамилия">
            <input id="name" name="name" placeholder="Имя">
            <input id="patronymic" name="patronymic" placeholder="Отчество">
            <input id="login" name="login" placeholder="Логин">

            <input type="password" id="password" name="password" placeholder="Пароль (для создания)">

            <select name="post" id="post">
                <option value="">Выберите Должность</option>
                <?php foreach ($posts as $p):
                    $p_id = htmlspecialchars($p['PK_POST']);
                    $p_name = htmlspecialchars($p['NAME']);
                ?>
                    <option value="<?= $p_id ?>">
                        <?= $p_name ?>
                    </option>
                <?php endforeach; ?>
            </select>


            <button type="submit" name="action" value="update">Изменить</button>


            <button type="submit" name="action" value="delete" onclick="return confirm('Вы уверены, что хотите удалить сотрудника?')">Удалить</button>

            <button type="submit" name="action" value="create">Добавить пользователя</button>
            
        </form>
    </main>

    <?php
    include("../../footer.php");
    ?>
    <script src="../../js/menu_script.js" defer></script>
    <script src="../../js/emplyoee_js/app_click.js" defer></script>
</body>

</html>