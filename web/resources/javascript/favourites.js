/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous 
 *
 * favourites.js
 *
 * This script sends favourite requests without reloading the page, updates
 * matching heart buttons, and handles request failures.
 *
 ******************************************************************************/

'use strict';

const favouriteButtons = document.querySelectorAll('.recipeFavouriteButton');

// Save or remove a favourite when the button is clicked
for (let i = 0; i < favouriteButtons.length; i++) {
    const button = favouriteButtons[i];

    button.addEventListener('click', function() { toggleFavourite(button); });
}

/* Save or remove a favourite */
async function toggleFavourite(button) {
    const recipeID = button.dataset.recipeId;

    // Check if recipe is currently saved
    let wasSaved = false;
    if (button.getAttribute('aria-pressed') === 'true') {
        wasSaved = true;
    }

    // Choose operation based on current save state
    let operation = 'save';
    if (wasSaved) {
        operation = 'remove';
    }

    const formData = new FormData();
    formData.set('recipe_id', recipeID);
    formData.set('operation', operation);

    setFavouriteBusy(recipeID, true);

    try {
        // Send the requested save/remove operation
        const response = await fetch('index.php?action=update_favourite', {method: 'POST', body: formData});

        // Read server respone and update favourite button
        let result = await response.text();
        result = result.trim();

        if (!response.ok || (result !== 'saved' && result !== 'removed')) {
            throw new Error();
        }

        updateFavouriteButtons(recipeID, result === 'saved');
    } catch (error) {
        const message = 'Could not update your favourites. Please try again.';
        button.title = message;
    } finally {
        setFavouriteBusy(recipeID, false);
    }
}

/* Prevent another request while the current recipe is being updated */
function setFavouriteBusy(recipeID, busy) {
    for (let i = 0; i < favouriteButtons.length; i++) {
        const button = favouriteButtons[i];

        // Disable or enable only buttons belonging to this recipe
        if (button.dataset.recipeId === recipeID) {
            button.disabled = busy;
        }
    }
}

/* Update every favourite button belonging to the same recipe */
function updateFavouriteButtons(recipeID, saved) {
    for (let i = 0; i < favouriteButtons.length; i++) {
        const button = favouriteButtons[i];

        // Skip favourite buttons for other recipes
        if (button.dataset.recipeId !== recipeID) {
            continue;
        }

        const recipeName = button.dataset.recipeName;
        const icon = button.querySelector('i');

        let label = 'Save ' + recipeName + ' to favourites';
        if (saved) {
            label = 'Remove ' + recipeName + ' from favourites';
        }

        button.setAttribute('aria-pressed', saved);
        button.setAttribute('aria-label', label);
        button.title = label;

        // Show filled heart when favourited and empty heart when not favourited
        icon.classList.toggle('fa-solid', saved);
        icon.classList.toggle('fa-regular', !saved);
    }
}