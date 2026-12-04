<?php
declare(strict_types=1);

/**
 * Сохраняет путь к текущей странице в сессии.
 *
 * @return void
 */
function saveCurrentPage(): void
{
    if (!isset($_SESSION['visited'])) {
        $_SESSION['visited'] = [];
    }
    
    // Добавляем текущую страницу, если её ещё нет в списке
    $currentPage = $_SERVER['PHP_SELF'];
    $_SESSION['visited'][] = $currentPage;
}

// Вызываем функцию
saveCurrentPage();
?>