<?php 
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - util
 *
 * formInput.php
 * 
 * This file provides helper functions for form inputs.
 *
 ******************************************************************************/

/* Get a string value from the submitted form */
function getPostString($name) {
    if (isset($_POST[$name]) && is_string($_POST[$name])) {
        return $_POST[$name];
    }

    return '';
}

/* Check submitted checkbox selections against the allowed values */
function getSelections($name, $allowedNames, $field) {
    if (!isset($_POST[$name])) {
        return [];
    }

    if (!is_array($_POST[$name])) {
        $field->setErrorMessage('Invalid selection.');
        return [];
    }

    $selected = [];

    foreach ($_POST[$name] as $name) {
        if (!is_string($name) || !in_array($name, $allowedNames, true)) {
            $field->setErrorMessage('Invalid selection.');
            continue;
        }

        if (!in_array($name, $selected, true)) {
            $selected[] = $name;
        }
    }

    return $selected;
}

/* Reads repeated rows from the submitted form */
function getPostRows($name, $columns, $field) {
    $rows = [];

    if (!isset($_POST[$name]) || !is_array($_POST[$name])) {
        $field->setErrorMessage('Invalid form rows.');
    } else {
        if (count($_POST[$name]) > 50) {
            $field->setErrorMessage('Use no more than 50 rows.');
        }

        foreach (array_slice($_POST[$name], 0, 50) as $submittedRow) {
            $row = [];

            foreach ($columns as $column) {
                $row[$column] = '';

                if (is_array($submittedRow) && isset($submittedRow[$column])
                && is_string($submittedRow[$column])) {
                    $row[$column] = trim($submittedRow[$column]);
                } else {
                    $field->setErrorMessage('Invalid form row.');
                }
            }

            $rows[] = $row;
        }
    }

    // Keep one blank row available when displaying the form again
    if (empty($rows)) {
        $blankRow = [];

        foreach ($columns as $column) {
            $blankRow[$column] = '';
        }

        $rows[] = $blankRow;
    }

    return $rows;
}