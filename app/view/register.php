<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View 
 *
 * register.php
 *
 * This file acts as the view for the Registration page in the Authentication module 
 * of the MySous application. It displays input fields for username, email, and
 * password. The form submits data to the controller for validation 
 * and processing. Validation error messages are displayed if the user enters 
 * invalid data. If the user enters valid data, the controller loads the home
 * page.
 *
 ******************************************************************************/

// Prevent direct access to this view. Must be loaded through the controller. 
if (!isset($fields, $username, $email, $formError)) {
    header('Location: /MySous/web/index.php?action=show_register');
    exit();
}

include __DIR__ . '/layout/header.php';
?>

<main class="authPage">
    <div class="authDiv">
        <div class="authIntro">
            <h1>Create an Account</h1>
            <p>Save your favourite recipes and keep your own recipes in one place.</p>
        </div>

        <div class="authForm">
            <?php if ($formError !== ''): ?>
                <p class="authError">
                    <?php echo htmlspecialchars($formError); ?>
                </p>
            <?php endif; ?>

            <form action="index.php" method="post" novalidate>
                <input type="hidden" name="action" value="register">
                <div class="authField">
                    <div class="labelRow">
                        <label for="registerUsername">
                            <i class="fa-solid fa-user"></i>
                            Username
                        </label>

                        <span id="registerUsernameError">
                            <?php echo $fields->getField('username')->getHTML(); ?>
                        </span>
                    </div>

                    <input id="registerUsername" type="text" name="username" maxlength="50"
                        value="<?php echo htmlspecialchars($username); ?>">

                    <p class="authHint" id="usernameRules">
                        3-50 characters. Use letters, numbers, and underscores.
                    </p>
                </div>

                <div class="authField">
                    <div class="labelRow">
                        <label for="registerEmail">
                            <i class="fa-solid fa-envelope"></i>
                            Email
                        </label>

                        <span id="registerEmailError">
                            <?php echo $fields->getField('email')->getHTML(); ?>
                        </span>
                    </div>

                    <input id="registerEmail" type="email" name="email" maxlength="255"
                        value="<?php echo htmlspecialchars($email); ?>">
                </div>

                <div class="authField">
                    <div class="labelRow">
                        <label for="registerPassword">
                            <i class="fa-solid fa-lock"></i>
                            Password
                        </label>

                        <span id="registerPasswordError">
                            <?php echo $fields->getField('password')->getHTML(); ?>
                        </span>
                    </div>

                    <input id="registerPassword" type="password" name="password" maxlength="16">

                    <p class="authHint" id="passwordRules">
                        8-16 characters with uppercase, lowercase, a number,
                        and a special character.
                    </p>
                </div>

                <div class="authField">
                    <div class="labelRow">
                        <label for="confirmPassword">
                            <i class="fa-solid fa-lock"></i>
                            Confirm password
                        </label>

                        <span id="confirmPasswordError">
                            <?php echo $fields->getField('confirmPassword')->getHTML(); ?>
                        </span>
                    </div>

                    <input id="confirmPassword" type="password" name="confirmPassword" maxlength="16">
                </div>

                <button class="authSubmit" type="submit">
                    Create account
                </button>
            </form>

            <p class="authBottom">
                Already have an account?
                <a href="index.php?action=show_login">Log in</a>
            </p>
        </div>
    </div>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
