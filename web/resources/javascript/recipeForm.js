/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous
 *
 * recipeForm.js
 *
 * This script adds and removes ingredient and instruction rows while keeping
 * the rest of the form up to date.
 *
 ******************************************************************************/

'use strict';

const ingredientRows = document.getElementById('ingredientRows');
const stepRows = document.getElementById('stepRows');
const addIngredientButton = document.getElementById('addIngredient');
const addStepButton = document.getElementById('addStep');

// Use increasing indexes so removed rows don't cause duplicate field names
let ingredientIndex = ingredientRows.children.length;
let stepIndex = stepRows.children.length;

addIngredientButton.hidden = false;
addStepButton.hidden = false;

/* Updates form after rows are added or removed */
function updateRows() {
    for (let i = 0; i < ingredientRows.children.length; i++) {
        const row = ingredientRows.children[i];
        const removeButton = row.querySelector('.recipeRemoveRow');

        removeButton.disabled = false;

        // Prevent the user from removing the last row
        if (ingredientRows.children.length === 1) {
            removeButton.disabled = true;
        }
    }

    let number = 1;

    for (let i = 0; i < stepRows.children.length; i++) {
        const row = stepRows.children[i];
        const formLabel = row.querySelector('.stepFormLabel');
        const removeButton = row.querySelector('.recipeRemoveRow');

        formLabel.textContent = 'Step ' + number;
        
        // Prevent the user from removing the last row
        removeButton.disabled = false; 
        if (stepRows.children.length === 1) {
            removeButton.disabled = true;
        }

        number++;
    }

    // Prevent adding more than 50 ingredients
    addIngredientButton.disabled = false; 
    if (ingredientRows.children.length >= 50) {
        addIngredientButton.disabled = true;
    }

    // Prevent adding more than 50 steps
    addStepButton.disabled = false;
    if (stepRows.children.length >= 50) {
        addStepButton.disabled = true;
    }
}

// Append another ingredient row 
addIngredientButton.addEventListener('click', function () {
    if (ingredientRows.children.length >= 50) {
        return;
    }

    const row = document.createElement('div');
    row.className = 'ingredientFormRow';

    row.innerHTML = `
        <label>
            <span>Amount</span>
            <input type="text" name="ingredients[${ingredientIndex}][amount]"
                maxlength="30" placeholder="1/2">
        </label>

        <label>
            <span>Unit</span>
            <input type="text" name="ingredients[${ingredientIndex}][unit]" 
                maxlength="30" placeholder="cup">
        </label>

        <label>
            <span>Ingredient</span>
            <input type="text" name="ingredients[${ingredientIndex}][name]"
                maxlength="150" placeholder="sugar">
        </label>

        <button type="button" class="recipeRemoveRow">
            <i class="fa-solid fa-xmark"></i>
        </button>
    `;

    // Add row and advance index
    ingredientRows.append(row);
    ingredientIndex++;

    // Update buttons and move focus to new row
    updateRows();
    row.querySelector('input').focus();
});

// Append another instruction row
addStepButton.addEventListener('click', function () {
    if (stepRows.children.length >= 50) {
        return;
    }

    const row = document.createElement('div');
    row.className = 'stepFormRow';

    row.innerHTML = `
        <label>
            <span class="stepFormLabel"></span>

            <textarea name="steps[${stepIndex}][instruction]" rows="3"
                maxlength="10000" placeholder="Describe this step."
            ></textarea>
        </label>

        <button type="button" class="recipeRemoveRow">
            <i class="fa-solid fa-xmark"></i>
        </button>
    `;

    // Add row and advance index
    stepRows.append(row);
    stepIndex++;

    // Update step numbers and buttons and move focus to new row
    updateRows();
    row.querySelector('textarea').focus();
});

const containers = [ingredientRows, stepRows];

// Handle row removal
for (let i = 0; i < containers.length; i++) {
    const container = containers[i];

    container.addEventListener('click', function(event) {
        const button = event.target.closest('.recipeRemoveRow');

        if (!button || !container.contains(button)) {
            return;
        }

        // Keep at least one row in each container
        if (container.children.length <= 1) {
            return;
        }

        // Move focus to previous row after removal
        const row = button.parentElement;
        let focusRow = row.previousElementSibling;

        if (!focusRow) {
            focusRow = row.nextElementSibling;
        }

        // Remove row and update form rows
        row.remove();
        updateRows();

        // Move focus to neighbouring row
        focusRow.querySelector('input, textarea').focus();
    });
}

updateRows();