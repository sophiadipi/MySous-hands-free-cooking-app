<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * login.php
 *
 * This file acts as the view for the Login page in the Authentication module of 
 * the MySous application. It displays input fields for email and password. 
 * The form submits data to the controller for validation and processing. 
 * Validation error messages are displayed if the user enters invalid data. 
 * If the user enters a valid email and matching password, the controller loads 
 * the homepage.  
 * 
 *
 ******************************************************************************/

// Prevent direct access to this view. Must be loaded through the controller. 
if (!isset($fields, $email, $formError)) {
    header('Location: /MySous/web/index.php?action=show_login');
    exit();
}

include __DIR__ . '/layout/header.php';
?>

<main class="authPage">
    <div class="authDiv">
        <div class="authIntro">
            <h1>Welcome Back</h1>
            <p>Log in to your MySous account to continue.</p>
        </div>

        <div class="authForm">
            <?php if ($formError !== ''): ?>
                <p class="authError">
                    <?php echo htmlspecialchars($formError); ?>
                </p>
            <?php endif; ?>

            <form action="index.php" method="post" novalidate>
                <input type="hidden" name="action" value="login">
                <div class="authField">
                    <div class="labelRow">
                        <label for="loginEmail">
                            <i class="fa-solid fa-envelope"></i>
                            Email
                        </label>

                        <span id="loginEmailError">
                            <?php echo $fields->getField('email')->getHTML(); ?>
                        </span>
                    </div>

                    <input id="loginEmail" type="email" name="email" maxlength="255" 
                    value="<?php echo htmlspecialchars($email); ?>">
                </div>

                <div class="authField">
                    <div class="labelRow">
                        <label for="loginPassword">
                            <i class="fa-solid fa-lock" aria-hidden="true"></i>
                            Password
                        </label>

                        <span id="loginPasswordError">
                            <?php echo $fields->getField('password')->getHTML(); ?>
                        </span>
                    </div>

                    <input id="loginPassword" type="password" name="password">
                </div>

                <button class="authSubmit" type="submit">Log in</button>
            </form>

            <p class="authBottom">
                Don't have an account?
                <a href="index.php?action=show_register">Sign up</a>
            </p>
        </div>
    </div>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
