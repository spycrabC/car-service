<?php
require_once "../../check.php";
checkUserRole('Администратор');
require_once "../../db.php";

$sql_query = 'SELECT *, CATEGORY_SERVICE.NAME AS CATEGORY_NAME, PK_CATEGORY_SERVICE FROM SERVICE
JOIN CATEGORY_SERVICE ON SERVICE.FK_CATEGORY_SERVICE = CATEGORY_SERVICE.PK_CATEGORY_SERVICE ';

$stmt = $pdo->prepare($sql_query);
$stmt->execute();

$services = $stmt->fetchAll();


$sql_query = 'SELECT * FROM CATEGORY_SERVICE';

$stmt = $pdo->prepare($sql_query);
$stmt->execute();

$category = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги</title>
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
                    <a href="contracts.php">Договоры</a>
                    <a href="/other_pages/login.php">Выйти</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <table>
            <thead>
                <tr">
                    <th>
                        Номер
                    </th>
                    <th>
                        Наименование
                    </th>
                    <th>
                        Описание
                    </th>
                    <th>
                        Категория услуги
                    </th>
                    <th>
                        Цена
                    </th>
                    <th>
                        Картинка
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php
                foreach ($services as $service):
                    $service_id = htmlspecialchars($service['PK_SERVICE']);
                    $name = htmlspecialchars($service['NAME']);
                    $desc = htmlspecialchars($service['DESCRIPTION']);
                    $id_category = htmlspecialchars($service['FK_CATEGORY_SERVICE']);
                    $price = htmlspecialchars($service['PRICE']);
                    $image_path = htmlspecialchars($service['IMAGE_PATH']);


                ?>
                    <tr onclick="AdminService('<?= $service_id ?>', 
                    '<?= $name ?>', 
                    '<?= $desc ?>', 
                    '<?= $id_category ?>', 
                    '<?= $price ?>', 
                    '<?= $image_path ?>'
                )">
                        <td>
                            <?= $service_id ?>
                        </td>

                        <td>
                            <?= $name ?>
                        </td>

                        <td>
                            <?= $desc ?>
                        </td>

                        <td>
                            <?= $id_category ?>
                        </td>

                        <td>
                            <?= $price ?>
                        </td>

                        <td>
                            <img width="200px" src="<?= "/" . $image_path ?>">
                        </td>
                    </tr>
                <?php
                    endforeach;
                ?>


            </tbody>
        </table>
        
        <form method="POST" class="adminmenu" action="/actions/hundle_services.php">

            <input type="hidden" id="service_id" name="service_id">

            <input id="name" name="name" placeholder="Название">
            <input id="description" name="description" placeholder="Описание"></input>

            <input id="price" name="price" placeholder="Цена">

            <input type="text" id="image_path" name="image_path">

            <select name="id_cat" id="id_cat">
                <option value="">Выберите Категорию</option>
                <?php foreach ($category as $cat):
                    $cat_id = htmlspecialchars($cat['PK_CATEGORY_SERVICE']);
                    $cat_name = htmlspecialchars($cat['NAME']);
                ?>
                    <option value="<?= $cat_id ?>">
                        <?= $cat_name ?>
                    </option>
                <?php endforeach; ?>
            </select>


            <button type="submit" name="action" value="update">Изменить</button>


            <button type="submit" name="action" value="delete" onclick="return confirm('Вы уверены, что хотите удалить услугу?')">Удалить</button>

            <button type="submit" name="action" value="create">Добавить пользователя</button>
            
        </form>
    </main>

    <?php
        include("../../footer.php");
    ?>
    <script src="../../js/menu_script.js" defer></script>
    <script src="/js/emplyoee_js/app_click.js" defer></script>
</body>

</html>