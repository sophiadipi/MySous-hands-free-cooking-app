<?php 
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 * 
 * MySous - View
 * 
 * databaseError.php
 * 
 * This file acts as the error view displayed when a database connection 
 * failure occurs. 
 * 
 ******************************************************************************/
 
 $pageTitle = 'Database Error | MySous'; 
 include __DIR__ . '/layout/header.php'; 
 ?>

<main class="errorPage">
    <h1>Unable to connect</h1>
    <p>MySous could not connect to the database. Please try again later.</p>
    <a class="accountButton" href="index.php"><i class="fa-solid fa-arrow-rotate-left"></i>Try again</a>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
