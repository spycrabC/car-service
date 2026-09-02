<?php

    require_once "../db.php";

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action     = $_POST['action'] ?? '';
        $user_id    = $_POST['user_id'] ?? '';

        $surname    = $_POST['surname'] ?? '';
        $name       = $_POST['name'] ?? '';
        $patronymic = $_POST['patronymic'] ?? '';
        $login      = $_POST['login'] ?? '';
        $password   = $_POST['password'] ?? '';
        $post_id    = filter_var($_POST['post'] ?? 0, FILTER_VALIDATE_INT);

        if($user_id > 0) {
            if($action === 'delete') {
                try {
                      $sql_del = 'DELETE FROM EMPLYOEE WHERE PK_EMPLOYEE = :id ';
                $stmt = $pdo->prepare($sql_del);
                $stmt->execute(['id' => $user_id]);
                }
                catch (PDOException $e) {
                    die("Ошибка удаления: " . $e->getMessage());
                }
              

            }
            elseif ($action === 'update') {
                if(!empty( $password)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    $sql_update = "UPDATE EMPLYOEE SET SURNAME = :surname, NAME = :name, PATRONYMIC = :patronymic, LOGIN = :login, PASSWORD = :password, FK_POST = :post_id
                    WHERE PK_EMPLOYEE = :id";
                    $stmt = $pdo->prepare($sql_update);
                    $stmt->execute([
                        'surname' => $surname,
                        'name' => $name,
                        'patronymic' => $patronymic,
                        'login' => $login,
                        'password' => $hashed_password,
                        'post_id' => $post_id,
                        'id' => $user_id
                    ]);
                }
                else {

                    $sql = "UPDATE EMPLYOEE SET SURNAME = :surname, NAME = :name, PATRONYMIC = :patronymic, 
                    LOGIN = :login, FK_POST = :post_id WHERE PK_EMPLOYEE = :id";
            
                    $params = [
                        'surname'    => $surname,
                        'name'       => $name,
                        'patronymic' => $patronymic,
                        'login'      => $login,
                        'post_id'    => $post_id,
                        'id'         => $user_id
                    ];
                }
            }
            else {


                if(empty($login) || empty($password) || empty($name) || empty($post_id)) {
                    die("Ошибка. Заполните все поля");
                }

                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                try {
                    $sql_create = 'INSERT INTO EMPLYOEE (SURNAME, NAME, PATRONYMIC, LOGIN, PASSWORD, FK_POST)
                    VALUES(:surname, :name, :patronymic, :login, :password, :post)';

                    $stmt = $pdo->prepare( $sql_create);
                    $stmt->execute([
                        'surname' => $surname,
                        'name' => $name,
                        'patronymic' => $patronymic,
                        'login' => $login,
                        'password' => $hashed_password,
                        'post' => $post_id,
                    ]);
                }
                catch(PDOException $ex) {
                    die("Произошла ошибка " . $ex);
                }
            }
        }
    }
    $redirect_url = $_SERVER['HTTP_REFERER'] ?? '../emlyoee_pages/index_admin.php';

    header("Location: " . $redirect_url);
    exit();

?>