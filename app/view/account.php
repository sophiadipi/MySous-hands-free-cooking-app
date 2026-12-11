<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View 
 *
 * account.php
 *
 * This file acts as the view for the My Account page of the MySous application.
 * It displays an account details form, change password form, and delete account
 * button, as well as shortcuts to the My Recipes and Favourites pages and a 
 * logout button. 
 *
 ******************************************************************************/

// Prevent direct access to this view. Must be loaded through the controller.
if (empty($_SESSION['user_id']) || !isset($fields, $username, $email)) {
    header('Location: /MySous/web/index.php?action=account');
    exit();
}

include __DIR__ . '/layout/header.php';
?>

<main class="accountPage">
    <a class="accountBackLink" href="index.php">&larr; Back to home</a>
    <div class="accountPageHeading">
        <div>
            <h1>My Account</h1>
            <p>Manage your account details and password.</p>
        </div>
        <form method="post" action="index.php?action=logout">
            <button class="accountButton" type="submit">
                <i class="fa-solid fa-right-from-bracket"></i> Log out
            </button>
        </form>
    </div>

    <nav class="accountShortcuts">
        <a class="accountShortcut" href="index.php?action=my_recipes">
            <i class="fa-solid fa-book-open"></i>
            <span><strong>My Recipes</strong></span>
            <i class="fa-solid fa-arrow-right"></i>
        </a>
        <a class="accountShortcut" href="index.php?action=favourites">
            <i class="fa-solid fa-heart"></i>
            <span><strong>Favourites</strong></span>
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </nav>

    <?php if ($formError !== ''): ?>
        <p class="accountNotice accountNoticeError"><?php echo htmlspecialchars($formError) ?></p>
    <?php elseif ($successMessage !== ''): ?>
        <p class="accountNotice"><?php echo htmlspecialchars($successMessage) ?></p>
    <?php endif; ?>

    <section class="accountPanel" id="accountDetails">
        <h2 id="accountDetailsTitle">Account details</h2>
        <form method="post" action="index.php?action=account#accountDetails" class="accountForm" novalidate>
            <input type="hidden" name="operation" value="details">
            <div class="accountField">
                <div class="accountLabelRow">
                    <label for="accountUsername">Username</label>
                    <span class="accountFieldError" id="usernameError">
                        <?php echo $fields->getField('username')->getHTML() ?>
                    </span>
                </div>
                <input type="text" id="accountUsername" name="username"
                    value="<?php echo htmlspecialchars($username) ?>" 
                    maxlength="50" required>
                <small id="usernameHint">3-50 characters. Use letters, numbers, and underscores.</small>
            </div>

            <div class="accountField">
                <div class="accountLabelRow">
                    <label for="accountEmail">Email</label>
                    
                </div>
                <input type="email" id="accountEmail" value="<?php echo htmlspecialchars($email) ?>" readonly>
                <small id="accountEmailHint">Your email address cannot be changed.</small>
            </div>

            <div class="accountField">
                <div class="accountLabelRow">
                    <label for="detailsPassword">Password</label>
                    <span class="accountFieldError" id="detailsPasswordError"><?php echo $fields->getField('detailsPassword')->getHTML(); ?></span>
                </div>
                <input type="password" id="detailsPassword" name="detailsPassword" required>
                <small id="detailsPasswordHint">Required to save changes to your account details.</small>
            </div>

            <div class="accountFormActions">
                <button class="accountButton" type="submit">Save changes</button>
            </div>
        </form>
    </section>

    <section class="accountPanel" id="accountPassword">
        <h2 id="accountPasswordTitle">Change password</h2>
        <form method="post" action="index.php?action=account#accountPassword" class="accountForm" novalidate>
            <input type="hidden" name="operation" value="password">

            <div class="accountField">
                <div class="accountLabelRow">
                    <label for="currentPassword">Current password</label>
                    <span class="accountFieldError" id="currentPasswordError">
                        <?php echo $fields->getField('currentPassword')->getHTML(); ?>
                    </span>
                </div>
                <input type="password" id="currentPassword" name="currentPassword">
            </div>

            <div class="accountField">
                <div class="accountLabelRow">
                    <label for="newPassword">New password</label>
                    <span class="accountFieldError" id="newPasswordError">
                        <?php echo $fields->getField('newPassword')->getHTML(); ?>
                    </span>
                </div>
                <input type="password" id="newPassword" name="newPassword" maxlength="16" required>
                <small id="newPasswordHint">8-16 characters with uppercase, lowercase, a number, and a special character.</small>
            </div>

            <div class="accountField">
                <div class="accountLabelRow">
                    <label for="confirmPassword">Confirm new password</label>
                    <span class="accountFieldError" id="confirmPasswordError">
                        <?php echo $fields->getField('confirmPassword')->getHTML(); ?>
                    </span>
                </div>
                <input type="password" id="confirmPassword" name="confirmPassword" maxlength="16" required>
            </div>

            <div class="accountFormActions">
                <button class="accountButton" type="submit">Update password</button>
            </div>
        </form>
    </section>

    <section class="accountPanel accountDeletePanel" id="accountDelete">
        <h2 id="accountDeleteTitle">Delete account</h2>

        <p class="accountPanelIntro">
            Permanently delete your account and uploaded recipes.
        </p>

        <button type="button" class="accountButton" id="openDeleteAccount">
            Delete account
        </button>
    </section>

    <dialog
        class="cookingDialog accountDeleteDialog" id="deleteAccountDialog"
        data-reopen="<?php if ($operation === 'delete') {echo 'true';} else {echo 'false';}?>"
    >
        <h2 id="deleteAccountDialogTitle">Delete your account?</h2>

        <p id="deleteAccountDescription">
            This permanently removes your account, uploaded recipes, and saved
            favourites. This cannot be undone.
        </p>

        <?php if ($operation === 'delete' && $formError !== ''): ?>
            <p class="accountNotice accountNoticeError">
                <?php echo htmlspecialchars($formError) ?>
            </p>
        <?php endif; ?>

        <form method="post" action="index.php?action=account" class="accountForm"
        id="deleteAccountForm" novalidate>
            <input type="hidden" name="operation" value="delete">

            <div class="accountField">
                <div class="accountLabelRow">
                    <label for="deletePassword">Current password</label>
                    <span class="accountFieldError" id="deletePasswordError">
                        <?php echo $fields->getField('deletePassword')->getHTML() ?>
                    </span>
                </div>

                <input type="password" id="deletePassword" name="deletePassword" required>
            </div>

            <label class="accountDeleteConfirmation">
                <input type="checkbox" id="deleteConfirmed" name="deleteConfirmed" value="1" required
                    <?php if ($deleteConfirmed): ?>checked<?php endif; ?>>

                <span>
                    I understand that my account and uploaded recipes will be
                    permanently deleted.
                </span>
            </label>

            <span class="accountFieldError" id="deleteConfirmedError">
                <?php echo $fields->getField('deleteConfirmed')->getHTML() ?>
            </span>

            <div class="accountDeleteDialogActions">
                <button type="button" id="cancelDeleteAccount">
                    Cancel
                </button>

                <button type="submit" class="cookingPrimaryButton">
                    Delete account
                </button>
            </div>
        </form>
    </dialog>
</main>

<script src="resources/javascript/deleteAccount.js" defer></script>

<?php include __DIR__ . '/layout/footer.php'; ?>
