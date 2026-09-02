<?php

session_start();

require_once "../db.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    if (!empty($login) && !empty($password)) {
        $emp_query = 'SELECT PK_EMPLOYEE, LOGIN, PASSWORD, POST.NAME as ROLE_NAME FROM EMPLYOEE 
            LEFT JOIN POST ON EMPLYOEE.FK_POST = POST.PK_POST
            WHERE LOGIN = :login';
        $stmt = $pdo->prepare($emp_query);
        $stmt->execute([
            'login' => $login,
        ]);
        $user = $stmt->fetch();
    }

    if ($user) {
        if (password_verify($password, $user['PASSWORD'])) {
            $_SESSION['user_id'] = $user['PK_EMPLOYEE'];
            $_SESSION['user']    = $user['LOGIN'];
            $_SESSION['role']    = $user['ROLE_NAME'];

            switch ($_SESSION['role']) {
                case 'Администратор':
                    
                    header("Location: /emlyoee_pages/index_admin.php");
                    exit;
                case 'Мастер':
                    header("Location: /emlyoee_pages/index_master.php");
                    exit;
                case 'Директор':
                    header("Location: /emlyoee_pages/index_director.php");
                    exit;
                case 'Диспетчер':
                    header("Location: /emlyoee_pages/index_dispatch.php");
                    exit;
            }
        }
        else {
        echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var elem = document.querySelector('#loginp');
                        if (elem) {
                            elem.style.display = 'block';
                            setTimeout(function() {
                    elem.style.opacity = 1;ы
                }, 10); 
                        }
                    });
                </script>";
    }
    } 
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="../styles/other_styles/style_login.css">
</head>

<body>
    <header>
        <div class="up-menu">
            <a class="left-button" href="../index.php">Главная страница</a>
            <div class="down-menu">
                <button class="btnmenu"></button>
                <div class="down-menu-content">
                    <a href="login.php">Авторизоваться</a>
                    <a href="status_application.php">Узнать статус заявки</a>
                </div>
            </div>
        </div>
    </header>
    <main>

        <form method="POST">
            <label for="surname">Ваш логин</label>
            <input id="login" name="login" type="text" required>
            <label for="password">Ваш пароль</label>
            <input id="password" type="password" name="password" required>

            <button type="submit">Авторизоваться</button>
            <p id="loginp">Введены неправильный данные</p>
        </form>
        <?php if (!empty($status_message)): ?>
            <div class="model-overlay" id="statusModal">
                <p class="modal-text"><?php echo $status_message; ?></p>
                <button class="modal-btn" onclick="document.getElementById('statusModal').remove()">ОК</button>
            </div>
        <?php endif; ?>

    </main>

    <?php
    include("../footer.php");
    ?>
    <script src="../js/menu_script.js" defer></script>
</body>

</html>