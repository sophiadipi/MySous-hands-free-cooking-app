/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous
 *
 * deleteRecipe.js
 *
 * This script opens or closes the delete recipe confirmation dialog.
 * The browser submits the form after confirmation.
 *
 ******************************************************************************/

'use strict';

const deleteDialog = document.getElementById('deleteRecipeDialog');
const deleteButtons = document.querySelectorAll('.recipeDeleteButton');

// Open confirmation dialog when delete button is clicked
for (let i = 0; i < deleteButtons.length; i++) {
    const button = deleteButtons[i];

    button.addEventListener('click', function () {
        document.getElementById('deleteRecipeID').value = button.dataset.recipeId;
        document.getElementById('deleteRecipeDescription').textContent =
            'Confirm you want to permanently delete "' + button.dataset.recipeName +
            '". This action cannot be undone.';
        deleteDialog.showModal();
    });
}

// Close the dialog when the cancel button is clicked
document.getElementById('cancelDeleteRecipe').addEventListener('click', function () {
    deleteDialog.close();
});
