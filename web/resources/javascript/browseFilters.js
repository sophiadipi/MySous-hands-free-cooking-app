/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous
 *
 * browseFilters.js
 *
 * This script closes filter dropdowns on outside clicks and ensures only one 
 * filter dropdown is open at a time.
 *
 ******************************************************************************/

'use strict';

const filterDropdowns = document.querySelectorAll('.browseFilters details.categoryFilter');

// Close each filter when the click is outside its dropdown
document.addEventListener('click', function (event) {
    for (let i = 0; i < filterDropdowns.length; i++) {
        const dropdown = filterDropdowns[i];

        if (!dropdown.contains(event.target)) {
            dropdown.open = false;
        }
    }
});

// Opening one dropdown closes the other
for (let i = 0; i < filterDropdowns.length; i++) {
    const dropdown = filterDropdowns[i];

    dropdown.addEventListener('toggle', function() {
        if (dropdown.open) {
            for (let j = 0; j < filterDropdowns.length; j++) {
                const otherDropdown = filterDropdowns[j];

                if (otherDropdown !== dropdown) {
                    otherDropdown.open = false;
                }
            }
        }
    });
}