<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * header.php
 * 
 * This file displays the shared header. 
 * 
 ******************************************************************************/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="resources/images/branding/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="resources/css/main.css">
</head>

<body>
    <header>
        <div class="headerContent">
            <a href="index.php" class="brand">
                <img src="resources/images/branding/logoAndWordmark.svg" alt="MySous" class="logo">
            </a>

            <nav class="navBar">
                <button type="button" id="navIcon">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <ul id="navMenu">
                <li>
                    <a href="index.php?action=browse" class="<?php if ($action === 'browse') { echo 'active'; } ?>">
                        Browse Recipes
                    </a>
                </li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li>
                            <div class="accountMenu">
                                <div class="accountMenuHeading">
                                <a href="index.php?action=account"
                                class="<?php if ($action === 'account' || $action === 'my_recipes' || $action === 'favourites') { echo 'active'; } ?>">
                                    My Account
                                </a>
                                    <button type="button" class="accountMenuToggle">
                                        <i class="fa-solid fa-caret-down"></i>
                                    </button>
                                </div>

                                <ul id="accountDropdown" hidden>
                                    <li>
                                        <a href="index.php?action=my_recipes"
                                        class="<?php if ($action === 'my_recipes') { echo 'active'; } ?>">
                                            My Recipes
                                        </a>
                                    </li>
                                    <li>
                                        <a href="index.php?action=favourites"
                                        class="<?php if ($action === 'favourites') { echo 'active'; } ?>">
                                            Favourites
                                        </a>
                                    </li>
                                    <li>
                                        <form method="post" action="index.php?action=logout">
                                            <button type="submit">Log out</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="index.php?action=show_login"
                            class="<?php if ($action === 'show_login' || $action === 'login') { echo 'active'; } ?>">
                                Log in
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=show_register"
                            class="signUpLink<?php if ($action === 'show_register' || $action === 'register') { echo ' active'; } ?>">
                                Sign up
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <script src="resources/javascript/navigation.js" defer></script>
