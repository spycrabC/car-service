<?php
require_once "db.php";
$query = 'SELECT PK_CATEGORY_SERVICE, NAME FROM CATEGORY_SERVICE';
$stmt = $pdo->prepare($query);
$stmt->execute();
$categories = $stmt->fetchAll();

$query_service = 'SELECT NAME, DESCRIPTION, FK_CATEGORY_SERVICE, PRICE, IMAGE_PATH FROM SERVICE';
$stmt = $pdo->prepare($query_service);
$stmt->execute();
$services = $stmt->fetchAll();

$query_mark = 'SELECT NAME, PK_MARK FROM MARK';
$stmt = $pdo->prepare($query_mark);
$stmt->execute();
$mark = $stmt->fetchAll();

$query_model = 'SELECT NAME, FK_MARK, PK_MODEL FROM MODEL';
$stmt = $pdo->prepare($query_model);
$stmt->execute();
$model = $stmt->fetchAll();

$query_bodytype = 'SELECT NAME, PK_BODYTYPE FROM BODYTYPE';
$stmt = $pdo->prepare($query_bodytype);
$stmt->execute();
$bodytype = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>"Гаечный ключ"</title>
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>
    <div class="bg-wrapper"></div>
    <header>
        <div class="up-menu">
            <a class="left-button" href="#image-pos">Слоган</a>
            <a class="left-button" href="#service">Посмотреть услуги</a>
            <a class="left-button" href="#application">Оставить заявку </a>


            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">
                    <a href="other_pages/login.php">Авторизоваться</a>
                    <a href="other_pages/status_application.php">Узнать статус заявки</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div id="image-pos">
            <div class="image-div">
                <div class="mask">
                    <div class="in-image-div">
                        <p>
                            Автосервис "Гаечный ключ" - это место, где честная диагностика встречается с
                            качественным ремонтом, а вы всегда знаете, за что платите.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div id="service" class="service-container">
            <div class="service">
                <h2>Некоторые услуги</h2>

                <select id="category-list" onchange="filterServices()">
                    <option value="all">Выберите категорию</option>
                    <?php
                    foreach ($categories as $category):
                        $id_cat = $category['PK_CATEGORY_SERVICE'];
                        $name_cat = $category['NAME'];

                    ?>
                        <option value='<?= $id_cat ?>'><?= $name_cat ?></option>
                    <?php
                    endforeach;
                    ?>

                </select>
                <div class="service-list">
                    <?php
                    foreach ($services as $service):
                        $name = htmlspecialchars($service['NAME']);
                        $path = htmlspecialchars($service['IMAGE_PATH']);
                        $desc = htmlspecialchars($service['DESCRIPTION']);
                        $price = htmlspecialchars($service['PRICE']);
                        $fk_cat = htmlspecialchars($service['FK_CATEGORY_SERVICE']);
                    ?>
                        <div class="service-card" data-cat="<?= $fk_cat  ?>">
                            <p><?= $name ?></p>

                            <img src="<?= $path  ?>">

                            <p><?= $desc ?></p>

                            <P>Стоимость: <?= $price ?></P>
                        </div>
                    <?php
                    endforeach;
                    ?>

                </div>
            </div>
        </div>
        <div id="application" class="application-container">
            <h2>Создать заявку на ремонт</h2>
            <div class="application">
                <form action="actions/send_application.php" method="POST">
                    <label for="name">Ваше имя</label>

                    <input id="name" name="name" required>

                    <label for="surname">Ваша фамилия</label>

                    <input id="surname" name="surname" required>

                    <label for="patronymic">Ваше отчество </label>

                    <input id="patronymic" name="patronymic" required>

                    <label for="number">Ваш номер телефона </label>

                    <input id="number" name="number" required>

                    <label for="mark">Марка вашего автомобиля</label>

                    <select id="mark" name="mark" onchange="filtercar()" required>
                        <option value="">Выберите марку</option>
                        <?php
                        foreach ($mark as $marks):
                            $id_mark = $marks['PK_MARK'];
                            $name_mark = $marks['NAME'];
                        ?>
                            <option required value='<?= $id_mark ?>'><?= $name_mark ?></option>
                        <?php
                        endforeach;
                        ?>
                    </select>

                    <label for="model">Модель вашего автомобиля</label>


                    <select id="model" name="model" required>
                        <option value="">Выберите модель</option>

                        <?php
                        foreach ($model as $models):
                            $name_model = $models['NAME'];
                            $id_model = $models['PK_MODEL'];
                            $fk_mark = $models['FK_MARK'];
                        ?>
                            <option required value='<?= $id_model  ?>' data-mark='<?= $fk_mark ?>'><?= $name_model ?></option>

                        <?php
                        endforeach;
                        ?>

                    </select>

                    <label for="bodytype">Кузов вашего автомобиля</label>

                    <select id="bodytype" name="bodytype" required>
                        <option value="">Выберите тип кузова</option>

                        <?php
                        foreach ($bodytype as $bodytypes):
                            $id_body = $bodytypes['PK_BODYTYPE'];
                            $name_body = $bodytypes['NAME'];
                        ?>

                            <option value="<?= $id_body  ?>"><?= $name_body ?></option>

                        <?php
                        endforeach;
                        ?>

                    </select>

                    <label for="year">Год выпуска вашего автомобиля</label>
                    <input id="year" type="text" name="year" required>

                    <label for="problem">Описание проблемы</label>
                    <textarea id="problem" name="problem_description" rows="4" placeholder="Что случилось с автомобилем?" required></textarea>

                    <button type="submit" class="submit-btn">Отправить заявку</button>
                    <p>Для дополнительной информации обращайтесь по номеру +7 000 000-00-00 </p>

                </form>

            </div>
        </div>
    </main>

    <?php
    include("footer.php");
    ?>

    <script src="js/category_script.js" defer></script>
    <script src="js/car_script.js" defer></script>
    <script src="js/menu_script.js" defer></script>
</body>

</html>