<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Функция для проверки прав доступа
 * @param string $required_role — роль, которой разрешен доступ
 */
function checkUserRole($required_role) {

    // 2. Если роль пользователя НЕ совпадает с нужной роли — перенаправляем на страницу ошибки или логина
    if ($_SESSION['role'] !== $required_role) {
        // Чтобы один сотрудник не лез к другому, можно жестко выкинуть его на авторизацию
        // ИЛИ перенаправить на его законную главную страницу
        header("Location: /other_pages/login.php?error=no_access");
        exit;
    }
}