<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * addRecipe.php
 *
 * This file acts as the view for the Add Recipe page of the MySous application.
 * It displays a form that allows users to add a new recipe. The form collects
 * details like recipe name, description, servings, prep and cook time,
 * categories/dietary preferences, ingredients, and instructions. Users can 
 * optionally upload a photo and can make the recipe either public or private.
 *
 ******************************************************************************/
// Prevent direct access to this view. Must be loaded through the controller. 
if (empty($_SESSION['user_id']) || !isset($fields, $categories)) {
    header('Location: /MySous/web/index.php?action=add_recipe');
    exit();
}

include __DIR__ . '/layout/header.php';
?>

<main class="submitForm recipeFormPage">
    <a class="recipeBackLink" href="index.php">
        &larr; Back to home
    </a>

    <div class="recipeFormIntro">
        <h1>Add New Recipe</h1>
        <p>Keep your favourite creations in your own recipe collection.</p>
    </div>

    <?php if ($formError !== ''): ?>
        <p class="recipeFormError">
            <?php echo htmlspecialchars($formError); ?>
        </p>
    <?php endif; ?>
    
    <form id="addRecipeForm" class="recipeForm" action="index.php?action=add_recipe" 
    method="post" enctype="multipart/form-data" novalidate>
        <section class="recipeFormSection">
            <h2 id="recipeBasicsTitle">Recipe details</h2>

            <div class="formFields">
                <div class="formGroup full">
                    <div class="labelRow">
                        <label for="recipeName">Recipe name</label>
                        <span class="error"><?php echo $fields->getField('name')->getHTML(); ?></span>
                    </div>

                    <input type="text" id="recipeName" name="name" maxlength="150" required
                        value="<?php echo htmlspecialchars($name); ?>">
                </div>

                <div class="formGroup full">
                    <div class="labelRow">
                        <label for="recipeDescription">
                            Description <span class="optionalLabel">(optional)</span>
                        </label>
                        <span class="error"><?php echo $fields->getField('description')->getHTML(); ?></span>
                    </div>

                    <textarea id="recipeDescription" name="description" rows="3" maxlength="10000"
                        placeholder="Tell us a little about this recipe."
                    ><?php echo htmlspecialchars($description); ?></textarea>
                </div>

                <div class="formGroup">
                    <div class="labelRow">
                        <label for="recipeServings">Servings</label>
                        <span class="error"><?php echo $fields->getField('servings')->getHTML(); ?></span>
                    </div>

                    <input id="recipeServings" name="servings" type="number" min="1" max="100"
                        step="1" required value="<?php echo htmlspecialchars($servings); ?>">
                </div>

                <div class="formGroup">
                    <div class="labelRow">
                        <label for="recipePrepTime">Prep time (minutes)</label>
                        <span class="error"><?php echo $fields->getField('prepTime')->getHTML(); ?></span>
                    </div>

                    <input id="recipePrepTime" name="prepTime" type="number" min="0" max="10000"
                        step="1" required value="<?php echo htmlspecialchars($prepTime); ?>">
                </div>

                <div class="formGroup">
                    <div class="labelRow">
                        <label for="recipeCookTime">Cook time (minutes)</label>
                        <span class="error"><?php echo $fields->getField('cookTime')->getHTML(); ?></span>
                    </div>

                    <input id="recipeCookTime" name="cookTime" type="number" min="0" max="10000"
                        step="1" required value="<?php echo htmlspecialchars($cookTime); ?>">
                </div>
            </div>
        </section>

        <section class="recipeFormSection">
            <h2 id="recipeTagsTitle">Categories and preferences</h2>

            <fieldset class="recipeChoiceGroup">
                <legend>Categories <span class="optionalLabel">(optional)</span></legend>

                <span class="error"><?php echo $fields->getField('categories')->getHTML(); ?></span>

                <div class="recipeChoices">
                    <?php foreach ($categories as $category): ?>
                        <label>
                            <input type="checkbox" name="categories[]"
                                value="<?php echo htmlspecialchars($category); ?>"
                                <?php if (in_array($category, $selectedCats, true)): ?>
                                    checked
                                <?php endif; ?>
                            >
                            <span><?php echo htmlspecialchars($category); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset class="recipeChoiceGroup">
                <legend>Dietary preferences <span class="optionalLabel">(optional)</span></legend>

                <span class="error"><?php echo $fields->getField('dietaryRestrictions')->getHTML(); ?></span>

                <div class="recipeChoices">
                    <?php foreach ($dietaryRestrictions as $restriction): ?>
                        <label>
                            <input type="checkbox" name="dietaryRestrictions[]"
                                value="<?php echo htmlspecialchars($restriction); ?>"
                                <?php if (in_array($restriction, $selectedDiets, true)): ?>
                                    checked
                                <?php endif; ?>
                            >
                            <span>
                                <?php echo htmlspecialchars($restriction); ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        </section>

        <section class="recipeFormSection">
            <h2 id="recipeIngredientsTitle">Ingredients</h2>

            <span class="error"><?php echo $fields->getField('ingredients')->getHTML(); ?></span>

            <div id="ingredientRows" class="recipeRepeatRows">
                <?php foreach ($ingredientRows as $index => $row): ?>
                    <div class="ingredientFormRow">
                        <label>
                            <span>Amount</span>
                            <input type="text" name="ingredients[<?php echo $index; ?>][amount]"
                                maxlength="30" placeholder="1/2"
                                value="<?php echo htmlspecialchars($row['amount']); ?>"
                            >
                        </label>

                        <label>
                            <span>Unit</span>
                            <input type="text" name="ingredients[<?php echo $index; ?>][unit]" maxlength="30"
                                placeholder="cup" value="<?php echo htmlspecialchars($row['unit']); ?>"
                            >
                        </label>

                        <label>
                            <span>Ingredient</span>
                            <input type="text" name="ingredients[<?php echo $index; ?>][name]"
                                maxlength="150" placeholder="sugar"
                                value="<?php echo htmlspecialchars($row['name']); ?>"
                            >
                        </label>

                        <button type="button" class="recipeRemoveRow">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" id="addIngredient" class="recipeSecondaryButton" hidden>
                <i class="fa-solid fa-plus"></i>Add ingredient
            </button>
        </section>

        <section class="recipeFormSection">
            <h2 id="recipeStepsTitle">Instructions</h2>

            <span class="error"><?php echo $fields->getField('steps')->getHTML(); ?></span>

            <div id="stepRows" class="recipeRepeatRows">
                <?php foreach ($stepRows as $index => $row): ?>
                    <div class="stepFormRow">
                        <label>
                            <span class="stepFormLabel">Step <?php echo $index + 1; ?></span>
                            <textarea name="steps[<?php echo $index; ?>][instruction]" rows="3"
                                maxlength="10000" placeholder="Describe this step."
                            ><?php echo htmlspecialchars($row['instruction']); ?></textarea>
                        </label>

                        <button type="button" class="recipeRemoveRow">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" id="addStep" class="recipeSecondaryButton" hidden>
                <i class="fa-solid fa-plus"></i>Add step
            </button>
        </section>

        <section class="recipeFormSection">
            <h2 id="recipePhotoTitle">Recipe photo</h2>

            <div class="formGroup">
                <div class="labelRow">
                    <label for="imageUpload">
                        Image <span class="optionalLabel">(optional)</span>
                    </label>
                    <span class="error"><?php echo $fields->getField('image')->getHTML(); ?></span>
                </div>

                <input type="file" id="imageUpload" name="image" accept=".jpg,.jpeg,.png,.webp">
            </div>
        </section>

        <section class="recipeFormSection">
            <h2 id="recipeVisibilityTitle">Visibility</h2>

            <label class="recipeVisibility">
                <input type="checkbox" name="isPublic" value="1" 
                    <?php if ($isPublic): ?>checked<?php endif; ?>>
                <span>Make this recipe public</span>
            </label>

            <p class="recipeFormHint">
                Public recipes are visible to other users on the browse page.
                Otherwise, only you can view your recipe.
            </p>
        </section>

        <div class="recipeFormActions">
            <a class="recipeCancelLink" href="index.php">Cancel</a>
            <button type="submit" class="recipeSaveButton">Save Recipe</button>
        </div>
    </form>
</main>

<script src="resources/javascript/recipeForm.js" defer></script>

<?php include __DIR__ . '/layout/footer.php'; ?>
