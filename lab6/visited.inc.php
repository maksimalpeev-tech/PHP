<?php
declare(strict_types=1);
function printVisitedPages(): void
{
    if (!isset($_SESSION['visited']) || empty($_SESSION['visited'])) {
        echo '<p>Вы ещё не посетили ни одной страницы.</p>';
        return;
    }
    
    echo '<h3>Список посещённых страниц:</h3>';
    echo '<ol>';
    foreach ($_SESSION['visited'] as $page) {
        echo '<li>' . htmlspecialchars($page, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    echo '</ol>';
}

printVisitedPages();
?>
