<?php
declare(strict_types=1);

function saveCurrentPage(): void
{
    if (!isset($_SESSION['visited'])) {
        $_SESSION['visited'] = [];
    }
    
    $currentPage = $_SERVER['PHP_SELF'];
    $_SESSION['visited'][] = $currentPage;
}

saveCurrentPage();
?>
