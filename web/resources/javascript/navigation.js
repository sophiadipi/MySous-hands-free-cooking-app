/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous
 *
 * navigation.js
 *
 * This script controls mobile navigation and account dropdowns, updates the
 * hamburger icon, and handles outside clicks and layout changes.
 *
 ******************************************************************************/

'use strict';

const navbarToggle = document.getElementById('navIcon');
const navMenu = document.getElementById('navMenu');
const navIcon = navbarToggle.querySelector('i');
const accountMenu = document.querySelector('.accountMenu');
const mobileLayout = window.matchMedia('(max-width: 700px)');
const desktopHover = window.matchMedia('(min-width: 701px) and (hover: hover) and (pointer: fine)');

/* Opens mobile nav menu and changes hamburger icon to an X icon */
function openMobileNavbar() {
    navMenu.classList.add('isOpen');
    navIcon.classList.replace('fa-bars', 'fa-xmark');
}

/* Closes mobile nav menu and restores the hamburger icon */
function closeMobileNavbar() {
    navMenu.classList.remove('isOpen');
    navIcon.classList.replace('fa-xmark', 'fa-bars');
    closeAccountMenu();
}

// Toggle mobile navigation when its button is clicked
navbarToggle.addEventListener('click', function () {
    if (navMenu.classList.contains('isOpen')) {
        closeMobileNavbar();
    } else {
        openMobileNavbar();
    }
});

// Close menus on outside clicks 
document.addEventListener('click', function (event) {
    if (!navbarToggle.contains(event.target) && !navMenu.contains(event.target)) {
        closeMobileNavbar();
    } else if (accountMenu && !accountMenu.contains(event.target)) {
        closeAccountMenu();
    }
});

// Close nav menu when a nav link is selected
navMenu.addEventListener('click', function (event) {
    if (event.target.closest('a')) {
        closeMobileNavbar();
    }
});

let accountToggle = null;
let accountDropdown = null;

/* Shows the My Account dropdown */
function openAccountMenu() {
    if (accountMenu) {
        accountDropdown.hidden = false;
        accountMenu.classList.add('isOpen');
    }
}

/* Hides the MyAccount dropdown */
function closeAccountMenu() {
    if (accountMenu) {
        accountDropdown.hidden = true;
        accountMenu.classList.remove('isOpen');
    }
}

/* Opens or closes the account dropdown based on its current state */
function toggleAccountMenu() {
    if (accountDropdown.hidden) {
        openAccountMenu();
    } else {
        closeAccountMenu();
    }
}

if (accountMenu) {
    accountToggle = accountMenu.querySelector('.accountMenuToggle');
    accountDropdown = document.getElementById('accountDropdown');
    const accountHeading = accountMenu.querySelector('.accountMenuHeading');

    // Toggle My Account dropdown when arrow button is clicked
    accountToggle.addEventListener('click', toggleAccountMenu);

    accountHeading.addEventListener('click', function (event) {
        if (mobileLayout.matches && !event.target.closest('a, button')) {
            toggleAccountMenu();
        }
    });

    // Open My Account dropdown on hover
    accountMenu.addEventListener('pointerenter', function (event) {
        if (desktopHover.matches && event.pointerType !== 'touch') {
            openAccountMenu();
        }
    });

    // Close My Account dropdown when the pointer leaves
    accountMenu.addEventListener('pointerleave', function () {
        if (desktopHover.matches && !accountMenu.contains(document.activeElement)) {
            closeAccountMenu();
        }
    });
}

mobileLayout.addEventListener('change', closeMobileNavbar);
desktopHover.addEventListener('change', closeAccountMenu);