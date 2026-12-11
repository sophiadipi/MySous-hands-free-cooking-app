<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Model
 *
 * RecipeDB.php
 *
 * This class retrieves and saves recipe data, provides browse filter options
 * and matching recipes, manages favourites, and checks access and ownership
 * for recipe operations.
 *
 ******************************************************************************/

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/Recipe.php';
require_once __DIR__ . '/Ingredient.php';
require_once __DIR__ . '/RecipeStep.php';

class RecipeDB {
    /* Retrieves public recipes with corresponding category and dietary labels */
    public static function getPublicRecipes() {
        $db = Database::getDB();

        $query = 'SELECT * FROM recipes WHERE is_public = 1 ORDER BY name';

        $statement = $db->prepare($query);
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        $statement->closeCursor();
        return self::getRecipesFromRows($result);
    }

    /* Attaches category and dietary labels to the returned recipe rows */
    private static function getRecipesFromRows($result) {
        $db = Database::getDB();
        $recipes = [];

        $categoriesQuery = 'SELECT c.name FROM recipe_categories AS rc
                            JOIN categories AS c ON c.category_id = rc.category_id
                            WHERE rc.recipe_id = :recipe_id
                            ORDER BY c.name';

        $categoriesStatement = $db->prepare($categoriesQuery);

        $dietaryRestrictionsQuery = 'SELECT dr.name FROM recipe_dietary_restrictions AS rdr
                                     JOIN dietary_restrictions AS dr
                                        ON dr.dietary_restriction_id = rdr.dietary_restriction_id
                                     WHERE rdr.recipe_id = :recipe_id
                                     ORDER BY dr.name';

        $dietaryRestrictionsStatement = $db->prepare($dietaryRestrictionsQuery);

        foreach ($result as $row) {
            $recipe = new Recipe($row['user_id'],
                                 $row['name'],
                                 $row['description'],
                                 $row['servings'],
                                 $row['prep_time'],
                                 $row['cook_time'],
                                 $row['image_path'],
                                 $row['is_public']);

            $recipe->setID($row['recipe_id']);

            $categoriesStatement->bindValue(':recipe_id', $row['recipe_id']);
            $categoriesStatement->execute();
            $categories = $categoriesStatement->fetchAll(PDO::FETCH_COLUMN);
            $recipe->setCategories($categories);

            $dietaryRestrictionsStatement->bindValue(':recipe_id', $row['recipe_id']);
            $dietaryRestrictionsStatement->execute();
            $dietaryRestrictions = $dietaryRestrictionsStatement->fetchAll(PDO::FETCH_COLUMN);
            $recipe->setDietaryRestrictions($dietaryRestrictions);

            $recipes[] = $recipe;
        }

        return $recipes;
    }

    /* Build the search query before retrieving matching public recipes */
    public static function searchAndFilterPublicRecipes($search = '', 
    $selectedCats = [], $selectedDiets = []) {
        $db = Database::getDB();
        $query = 'SELECT r.* FROM recipes AS r WHERE r.is_public = 1';
        $parameters = [];

        if ($search !== '') {
            $query .= ' AND r.name LIKE :search';
            $parameters['search'] = '%' . $search . '%';
        }

        if (!empty($selectedCats)) {
            $categoryConditions = [];

            foreach ($selectedCats as $index => $category) {
                $parameter = 'category' . $index;
                $categoryConditions[] = 'c.name = :' . $parameter;
                $parameters[$parameter] = $category;
            }

            $query .= ' AND EXISTS (SELECT 1 FROM recipe_categories AS rc
                        JOIN categories AS c ON c.category_id = rc.category_id
                        WHERE rc.recipe_id = r.recipe_id 
                        AND ('. implode(' OR ', $categoryConditions) . '))';
        }

        foreach ($selectedDiets as $index => $restriction) {
            $parameter = 'restriction' . $index;
            $query .= ' AND EXISTS (SELECT 1 FROM recipe_dietary_restrictions AS rdr
                        JOIN dietary_restrictions AS dr
                        ON dr.dietary_restriction_id = rdr.dietary_restriction_id
                        WHERE rdr.recipe_id = r.recipe_id
                            AND dr.name = :' . $parameter . ')';
            $parameters[$parameter] = $restriction;
        }

        $query .= ' ORDER BY r.name';
        $statement = $db->prepare($query);

        foreach ($parameters as $name => $value) {
            $statement->bindValue(':' . $name, $value, PDO::PARAM_STR);
        }

        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        return self::getRecipesFromRows($result);
    }

    /* Retrieve favourited recipes the user can access */
    public static function getFavouritesByUserID($userID) {
        $db = Database::getDB();

        $query = 'SELECT r.* FROM recipes AS r
                  JOIN favourites AS f ON r.recipe_id = f.recipe_id
                  WHERE f.user_id = :user_id AND (r.is_public = 1 OR r.user_id = f.user_id)
                  ORDER BY r.name';

        $statement = $db->prepare($query);
        $statement->bindValue(':user_id', $userID);
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        return self::getRecipesFromRows($result);
    }

    /* Add a favourited recipe for the specified user */
    public static function addFavourite($userID, $recipeID) {
        if (self::isFavourite($userID, $recipeID)) {
            return true;
        }

        $db = Database::getDB();

        $query = 'INSERT INTO favourites (user_id, recipe_id)
                  VALUES (:user_id, :recipe_id)';
        
        $statement = $db->prepare($query);
        $statement->bindValue(':user_id', $userID);
        $statement->bindValue(':recipe_id', $recipeID);

        try {
            $result = $statement->execute();
        } catch (PDOException $e) {
            $duplicateEntry = false;
            if (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062) {
                $duplicateEntry = true;
            }

            if (!$duplicateEntry) {
                throw $e;
            }

            $result = self::isFavourite($userID, $recipeID);
        }

        $statement->closeCursor();

        if ($result === false) {
            return false; 
        }

        return true;
    }

    /* Remove the a favourited recipe for the specified user */
    public static function removeFavourite($userID, $recipeID) {
        $db = Database::getDB();

        $query = 'DELETE FROM favourites 
                  WHERE user_id = :user_id AND recipe_id = :recipe_id';
        
        $statement = $db->prepare($query);
        $statement->bindValue(':user_id', $userID);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->execute();
        $result = $statement->rowCount();
        $statement->closeCursor();

        if ($result === 0) {
            return false;
        }

        return true;
    }

    /* Retrieves ingredients in their stored order */
    public static function getIngredientsByRecipeID($recipeID) {
        $db = Database::getDB();

        $query = 'SELECT ingredient_id, recipe_id, name, amount, unit, position
                  FROM ingredients
                  WHERE recipe_id = :recipe_id
                  ORDER BY position, ingredient_id';

        $statement = $db->prepare($query);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        $ingredients = [];

        foreach ($result as $row) {
            $ingredient = new Ingredient($row['recipe_id'],
                                         $row['name'],
                                         $row['amount'],
                                         $row['unit'],
                                         $row['position']);

            $ingredient->setID($row['ingredient_id']);
            $ingredients[] = $ingredient;
        }

        return $ingredients;
    }

    /* Inserts an ingredient and returns its generated database ID */
    public static function addIngredientToRecipe($ingredient) {
        $db = Database::getDB();

        $recipeID = $ingredient->getRecipeID();
        $name = $ingredient->getName();
        $amount = $ingredient->getAmount();
        $unit = $ingredient->getUnit();
        $position = $ingredient->getPosition();

        $query = 'INSERT INTO ingredients (recipe_id, name, amount, unit, position)
                  VALUES (:recipe_id, :name, :amount, :unit, :position)';
        
        $statement = $db->prepare($query);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->bindValue(':name', $name);
        $statement->bindValue(':amount', $amount);
        $statement->bindValue(':unit', $unit);
        $statement->bindValue(':position', $position);
        $statement->execute();
        $newIngredientID = $db->lastInsertId();
        $statement->closeCursor();

        return $newIngredientID;
    }

    /* Retrieves recipe steps for the specified recipe in order */
    public static function getStepsByRecipeID($recipeID) {
        $db = Database::getDB();

        $query = 'SELECT step_id, recipe_id, step_number, instruction
                  FROM recipe_steps
                  WHERE recipe_id = :recipe_id
                  ORDER BY step_number';

        $statement = $db->prepare($query);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        $steps = [];

        foreach ($result as $row) {
            $step = new RecipeStep($row['recipe_id'],
                                   $row['step_number'],
                                   $row['instruction']);

            $step->setID($row['step_id']);
            $steps[] = $step;
        }

        return $steps;
    }

    /* Inserts an instruction and returns its generated ID */
    public static function addStepToRecipe($recipeStep) {
        $db = Database::getDB();

        $recipeID = $recipeStep->getRecipeID();
        $stepNumber = $recipeStep->getStepNumber();
        $instruction = $recipeStep->getInstruction();

        $query = 'INSERT INTO recipe_steps (recipe_id, step_number, instruction)
                  VALUES (:recipe_id, :step_number, :instruction)';
        
        $statement = $db->prepare($query);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->bindValue(':step_number', $stepNumber);
        $statement->bindValue(':instruction', $instruction);
        $statement->execute();
        $newStepID = $db->lastInsertId();
        $statement->closeCursor();

        return $newStepID;
    }

    /* Saves a recipe and its related records and returns its ID */
    public static function addRecipe($recipe, $ingredients, $steps) {
        $db = Database::getDB();
        $db->beginTransaction();

        try {
            $userID = $recipe->getUserID();
            $name = $recipe->getName();
            $description = $recipe->getDescription();
            $servings = $recipe->getServings();
            $prepTime = $recipe->getPrepTime();
            $cookTime = $recipe->getCookTime();
            $imagePath = $recipe->getImagePath();
            $isPublic = $recipe->getIsPublic();

            $query = 'INSERT INTO recipes (user_id, name, description, servings,
                        prep_time, cook_time, image_path, is_public)
                      VALUES (:user_id, :name, :description, :servings, :prep_time,
                        :cook_time, :image_path, :is_public)';

            $statement = $db->prepare($query);
            $statement->bindValue(':user_id', $userID);
            $statement->bindValue(':name', $name);
            $statement->bindValue(':description', $description);
            $statement->bindValue(':servings', $servings);
            $statement->bindValue(':prep_time', $prepTime);
            $statement->bindValue(':cook_time', $cookTime);
            $statement->bindValue(':image_path', $imagePath);
            $statement->bindValue(':is_public', $isPublic, PDO::PARAM_BOOL);
            $statement->execute();
            $newRecipeID = $db->lastInsertId();
            $statement->closeCursor();

            $categoryQuery = 'INSERT INTO recipe_categories (recipe_id, category_id)
                              SELECT :recipe_id, category_id FROM categories WHERE name = :name';
            $categoryStatement = $db->prepare($categoryQuery);

            foreach ($recipe->getCategories() as $category) {
                $categoryStatement->bindValue(':recipe_id', $newRecipeID);
                $categoryStatement->bindValue(':name', $category);
                $categoryStatement->execute();
            }

            $categoryStatement->closeCursor();

            $dietsQuery = 'INSERT INTO recipe_dietary_restrictions (recipe_id, dietary_restriction_id)
                           SELECT :recipe_id, dietary_restriction_id
                           FROM dietary_restrictions WHERE name = :name';

            $dietsStatement = $db->prepare($dietsQuery);

            foreach ($recipe->getDietaryRestrictions() as $restriction) {
                $dietsStatement->bindValue(':recipe_id', $newRecipeID);
                $dietsStatement->bindValue(':name', $restriction);
                $dietsStatement->execute();
            }

            $dietsStatement->closeCursor();

            foreach ($ingredients as $index => $row) {
                $amount = null;
                $unit = null;

                if ($row['amount'] !== '') {
                    $amount = $row['amount'];
                }

                if ($row['unit'] !== '') {
                    $unit = $row['unit'];
                }

                $ingredient = new Ingredient($newRecipeID,
                                             $row['name'],
                                             $amount,
                                             $unit,
                                             $index + 1);

                self::addIngredientToRecipe($ingredient);
            }

            foreach ($steps as $index => $instruction) {
                $step = new RecipeStep($newRecipeID,
                                       $index + 1,
                                       $instruction);

                self::addStepToRecipe($step);
            }

            $db->commit();

            return $newRecipeID;

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    /* Retrieves recipes owned by the specified user */
    public static function getRecipesByUserID($userID) {
        $db = Database::getDB();

        $query = 'SELECT * FROM recipes WHERE user_id = :user_id';

        $statement = $db->prepare($query);
        $statement->bindValue(':user_id', $userID);
        $statement->execute();
        $result = $statement->fetchAll();
        $statement->closeCursor();

        $recipes = [];

        foreach ($result as $row) {
            $recipe = new Recipe($row['user_id'],
                                 $row['name'],
                                 $row['description'],
                                 $row['servings'],
                                 $row['prep_time'],
                                 $row['cook_time'],
                                 $row['image_path'],
                                 $row['is_public']);
            
            $recipe->setID($row['recipe_id']);

            $recipes[] = $recipe;
        }

        return $recipes;
    }

    /* Returns favourited recipe IDs for the specified user */
    public static function getFavouriteRecipeIDs($userID) {
        $db = Database::getDB();

        $query = 'SELECT recipe_id FROM favourites WHERE user_id = :user_id';

        $statement =$db->prepare($query);
        $statement->bindValue(':user_id', $userID);
        $statement->execute();
        $recipeIDs = $statement->fetchAll(PDO::FETCH_COLUMN);
        $statement->closeCursor();

        $favouriteIDs = [];

        foreach ($recipeIDs as $recipeID) {
            $favouriteIDs[] = (int) $recipeID;
        }

        return $favouriteIDs;
    }

    /* Checks if this user has the specified recipe favourited */
    public static function isFavourite($userID, $recipeID) {
        $db = Database::getDB();

        $query = 'SELECT 1 FROM favourites
                  WHERE user_id = :user_id AND recipe_id = :recipe_id';

        $statement = $db->prepare($query);
        $statement->bindValue(':user_id', $userID);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->execute();
        $result = $statement->fetchColumn();
        $statement->closeCursor();

        if ($result === false) {
            return false;
        }

        return true;
    }

    /* Checks if the specified recipe can be accessed by the specified user */
    public static function canAccessRecipe($userID, $recipeID) {
        $db = Database::getDB();

        $query = 'SELECT 1 FROM recipes WHERE recipe_id = :recipe_id
                    AND (is_public = 1 OR user_id = :user_id)';

        $statement = $db->prepare($query);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->bindValue(':user_id', $userID);
        $statement->execute();
        $result = $statement->fetchColumn();
        $statement->closeCursor();

        if ($result === false) {
            return false;
        }

        return true;
    }

    /* Retrieves category names */
    public static function getCategoryNames() {
        $db = Database::getDB();

        $query = 'SELECT name FROM categories ORDER BY name';

        $statement = $db->prepare($query);
        $statement->execute();
        $names = $statement->fetchAll(PDO::FETCH_COLUMN);
        $statement->closeCursor();

        return $names;
    }

    /* Retrieves dietary restriction names */
    public static function getDietaryRestrictionNames() {
        $db = Database::getDB();

        $query = 'SELECT name FROM dietary_restrictions ORDER BY name';

        $statement = $db->prepare($query);
        $statement->execute();
        $names = $statement->fetchAll(PDO::FETCH_COLUMN);
        $statement->closeCursor();

        return $names;
    }

    /* Retrieve recipe details for a public recipe or a recipe owned by specified user */
    public static function getAccessibleRecipeByID($recipeID,$userID = null) {
        $db = Database::getDB();
    
        $query = 'SELECT * FROM recipes
                  WHERE recipe_id = :recipe_id AND (is_public = 1 OR user_id = :user_id)';
    
        $statement = $db->prepare($query);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->bindValue(':user_id', $userID);
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();
    
        if ($row === false) {
            return null;
        }
    
        $recipe = new Recipe($row['user_id'],
                             $row['name'],
                             $row['description'],
                             $row['servings'],
                             $row['prep_time'],
                             $row['cook_time'],
                             $row['image_path'],
                             $row['is_public']
        );
    
        $recipe->setID($row['recipe_id']);

        $categoriesQuery = 'SELECT c.name FROM recipe_categories AS rc
                            JOIN categories AS c ON c.category_id = rc.category_id
                            WHERE rc.recipe_id = :recipe_id
                            ORDER BY c.name';
    
        $statement = $db->prepare($categoriesQuery);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->execute();
        $categories = $statement->fetchAll(PDO::FETCH_COLUMN);
        $statement->closeCursor();

        $recipe->setCategories($categories);

        $dietsQuery = 'SELECT dr.name
                       FROM recipe_dietary_restrictions AS rdr
                       JOIN dietary_restrictions AS dr
                           ON dr.dietary_restriction_id = rdr.dietary_restriction_id
                       WHERE rdr.recipe_id = :recipe_id
                       ORDER BY dr.name';
    
        $statement = $db->prepare($dietsQuery);
        $statement->bindValue(':recipe_id', $recipeID);
        $statement->execute();
        $dietaryRestrictions = $statement->fetchAll(PDO::FETCH_COLUMN);
        $statement->closeCursor();

        $recipe->setDietaryRestrictions($dietaryRestrictions);
    
        return $recipe;
    }

    /* Deletes a recipe owned by the specified user and its related data */
    public static function deleteRecipe($recipeID, $userID) {
        $db = Database::getDB();
        $db->beginTransaction();

        try {
            $imageQuery = 'SELECT image_path FROM recipes
                      WHERE recipe_id = :recipe_id AND user_id = :user_id FOR UPDATE';

            $statement = $db->prepare($imageQuery);
            $statement->bindValue(':recipe_id', $recipeID);
            $statement->bindValue(':user_id', $userID);
            $statement->execute();
            $recipe = $statement->fetch(PDO::FETCH_ASSOC);
            $statement->closeCursor();

            if ($recipe === false) {
                $db->rollBack();
                return null;
            }

            $deleteQuery = 'DELETE FROM recipes
                      WHERE recipe_id = :recipe_id AND user_id = :user_id';

            $statement = $db->prepare($deleteQuery);
            $statement->bindValue(':recipe_id', $recipeID);
            $statement->bindValue(':user_id', $userID);
            $result = $statement->execute();
            $changed = $statement->rowCount();
            $statement->closeCursor();

            if (!$result || $changed !== 1) {
                throw new RuntimeException('Recipe deletion failed.');
            }

            $db->commit();
            return [$recipe['image_path']];

        } catch (Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }
    }
}