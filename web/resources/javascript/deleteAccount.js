/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous
 *
 * deleteAccount.js
 *
 * This script opens or closes the delete account confirmation dialog. The 
 * browser submits the form after confirmation. 
 *
 ******************************************************************************/

'use strict';

const openButton = document.getElementById('openDeleteAccount');
const dialog = document.getElementById('deleteAccountDialog');
const cancelButton = document.getElementById('cancelDeleteAccount');
const passwordInput = document.getElementById('deletePassword');
const confirmation = document.getElementById('deleteConfirmed');

// Open dialog when Delete button is clicked
openButton.addEventListener('click', function () {
    dialog.showModal();
});

// Close dialog when Cancel is clicked
cancelButton.addEventListener('click', function () {
    dialog.close();
});

// Clear inputs and return focus to delete button when dialog is closed
dialog.addEventListener('close', function () {
    document.getElementById('accountDelete').scrollIntoView();
    passwordInput.value = '';
    confirmation.checked = false;
    openButton.focus();
});

// Reopen dialog after a failed deletion
if (dialog.dataset.reopen === 'true') {
    document.getElementById('accountDelete').scrollIntoView();
    dialog.showModal();
    passwordInput.focus();
}