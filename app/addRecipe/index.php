<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Add Recipe 
 *
 * index.php
 * 
 * This script acts as the controller for the Add Recipe module of the MySous 
 * application. It handles incoming user requests, performs database operations,
 * and allows users to upload their own recipes. 
 *
 ******************************************************************************/

require_once __DIR__ . '/../model/RecipeDB.php';
require_once __DIR__ . '/../model/Validate.php';
require_once __DIR__ . '/../util/formInput.php';

// Check that the user is logged in and redirect to login page if not
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?action=show_login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET' 
&& $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit();
}

$pageTitle = 'Add New Recipe | MySous';
$formError = '';

// Create Validate object and set up fields that will be validated
$validate = new Validate();
$fields = $validate->getFields();
$fieldNames = ['name', 'description', 'servings', 'prepTime',
    'cookTime', 'categories', 'dietaryRestrictions', 
    'ingredients', 'steps', 'image'];

foreach ($fieldNames as $fieldName) {
    $fields->addField($fieldName);
}

// Load categories and dietary restrictions from DB
$categories = RecipeDB::getCategoryNames();
$dietaryRestrictions = RecipeDB::getDietaryRestrictionNames();

// Set default form values
$name = '';
$description = '';
$servings = '4';
$prepTime = '0';
$cookTime = '0';
$selectedCats = [];
$selectedDiets = [];
$isPublic = false;
$ingredientRows = [['name' => '', 'amount' => '', 'unit' => '']];
$stepRows = [['instruction' => '']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim(getPostString('name'));
    $description = trim(getPostString('description'));
    $servings = trim(getPostString('servings'));
    $prepTime = trim(getPostString('prepTime'));
    $cookTime = trim(getPostString('cookTime'));
    $selectedCats = getSelections('categories', 
        $categories, $fields->getField('categories'));
    $selectedDiets = getSelections('dietaryRestrictions',
        $dietaryRestrictions, $fields->getField('dietaryRestrictions'));
    $ingredientRows = getPostRows('ingredients', 
        ['name', 'amount', 'unit'], $fields->getField('ingredients'));
    $stepRows = getPostRows('steps', ['instruction'], 
        $fields->getField('steps'));

    if (getPostString('isPublic') === '1') {
        $isPublic = true;
    }

    // Validate input fields
    $validate->text('name', $name, true, 1, 150);
    $validate->text('description', $description, false, 1, 10000);
    $servingsValue = $validate->integer('servings', $servings, 1, 100);
    $prepValue = $validate->integer('prepTime', $prepTime, 0, 10000);
    $cookValue = $validate->integer('cookTime', $cookTime, 0, 10000); 

    $ingredientsToSave = [];

    foreach ($ingredientRows as $row) {
        if ($row['name'] === '' && $row['amount'] === '' && $row['unit'] === '') {
            continue;
        }

        // Ensure ingredient name is submitted and <= 150 chars
        if ($row['name'] === '' || strlen($row['name']) > 150) {
            $fields->getField('ingredients')->setErrorMessage(
                'Ingredient name required (max 150 characters).'
            );
        // Ensure amount and unit are <= 30 chars
        } else if (strlen($row['amount']) > 30 || strlen($row['unit']) > 30) {
            $fields->getField('ingredients')->setErrorMessage(
                'Amount and unit: max 30 characters each.'
            );
        }

        $ingredientsToSave[] = $row;
    }

    // Ensure each recipe has at least one ingredient
    if (empty($ingredientsToSave)) {
        $fields->getField('ingredients')->setErrorMessage('Add at least one ingredient.');
    }

    $stepsToSave = [];

    foreach ($stepRows as $row) {
        if ($row['instruction'] === '') {
            continue;
        }

        if (strlen($row['instruction']) > 10000) {
            $fields->getField('steps')->setErrorMessage('Max 10,000 characters.');
        }

        $stepsToSave[] = $row['instruction'];
    }

    // Ensure each recipe has at least one instruction
    if (empty($stepsToSave)) {
        $fields->getField('steps')->setErrorMessage('Add at least one instruction.');
    }

    // Validate image
    $imageUpload = $validate->image('image');

    // Save recipe if there are no errors
    if (!$fields->hasErrors()) {
        $imagePath = null;
        $uploadedFile = null;

        try {
            if ($imageUpload !== null) {
                // Generate a unique filename
                $tempPath = $imageUpload['temporaryPath'];
                $extension = $imageUpload['extension'];
                $newFileName = uniqid('recipe_', true) . '.' . $extension;
            
                $targetDirectory = __DIR__ . '/../../web/resources/images/uploads/recipes/';
                $newFilePath = $targetDirectory . $newFileName;
            
                // Move the image into the recipe image folder
                if (move_uploaded_file($tempPath, $newFilePath)) {
                    $uploadedFile = $newFilePath;
                    $imagePath = 'resources/images/uploads/recipes/' . $newFileName;
                } else {
                    throw new RuntimeException('Upload failed.');
                }
            }

            $recipeDescription = null;

            if ($description !== '') {
                $recipeDescription = $description;
            }

            $recipe = new Recipe($_SESSION['user_id'], $name, $recipeDescription,
                                 $servingsValue, $prepValue, $cookValue, $imagePath,
                                 $isPublic);

            $recipe->setCategories($selectedCats);
            $recipe->setDietaryRestrictions($selectedDiets);

            // Save the recipe (with ingredients and instructions) to DB
            $recipeID = RecipeDB::addRecipe($recipe, $ingredientsToSave, $stepsToSave);

            // Redirect to recipe details page
            header('Location: index.php?action=recipe&id=' . $recipeID);
            exit();

        } catch (Throwable $e) {
            // Remove the uploaded image if saving failed
            if ($uploadedFile !== null && is_file($uploadedFile)) {
                unlink($uploadedFile);
            }

            error_log($e);

            $formError = 'Your recipe could not be saved. Please try again. If you selected a photo, select it again.';
        }
    } else {
        http_response_code(422);
        $formError = 'Please check the highlighted fields. If you selected a photo, select it again.';
    }

}

include __DIR__ . '/../view/addRecipe.php';
    
