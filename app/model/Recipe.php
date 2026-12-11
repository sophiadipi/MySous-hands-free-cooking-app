<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Model
 *
 * Recipe.php
 *
 * The Recipe class represents a recipe object in the MySous application. It 
 * stores recipe information including recipe ID, user ID, recipe name, description,
 * servings, prep time, cook time, image path, and visibility status. The class
 * provides getter and setter methods for accessing and modifying object properties.
 *
 ******************************************************************************/

class Recipe {
    private $recipeID, $userID, $name, $description, $servings, $prepTime, $cookTime, $imagePath, $isPublic, 
        $categories = [], $dietaryRestrictions = [];

    public function __construct($userID, $name, $description, $servings, $prepTime, $cookTime, $imagePath, $isPublic = false) {
        $this->userID = $userID;
        $this->name = $name;
        $this->description = $description;
        $this->servings = $servings;
        $this->prepTime = $prepTime;
        $this->cookTime = $cookTime;
        $this->imagePath = $imagePath;
        $this->isPublic = $isPublic;
    }

    public function getID() {
        return $this->recipeID;
    }

    public function setID($recipeID) {
        $this->recipeID = $recipeID;
    }

    public function getUserID() {
        return $this->userID;
    }

    public function setUserID($userID) {
        $this->userID = $userID;
    }

    public function getName() {
        return $this->name;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function getDescription() {
        return $this->description;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    

    public function getPrepTime() {
        return $this->prepTime;
    }

    public function getServings() {
        return $this->servings;
    }

    public function setServings($servings) {
        $this->servings = $servings;
    }

    public function setPrepTime($prepTime) {
        $this->prepTime = $prepTime;
    }

    public function getCookTime() {
        return $this->cookTime;
    }

    public function setCookTime($cookTime) {
        $this->cookTime = $cookTime;
    }

    public function getImagePath()
    {
        if ($this->imagePath === null || trim($this->imagePath) === '') {
            return 'resources/images/recipeImages/placeholder.png';
        }

        return $this->imagePath;
    }

    public function setImagePath($imagePath) {
        $this->imagePath = $imagePath;
    }

    public function getIsPublic() {
        return $this->isPublic;
    }

    public function setIsPublic($isPublic) {
        $this->isPublic = $isPublic;
    }
    
    public function getCategories() {
        return $this->categories;
    }

    public function setCategories($categories) {
        $this->categories = $categories; 
    }

    public function getDietaryRestrictions() {
        return $this->dietaryRestrictions;
    }

    public function setDietaryRestrictions($dietaryRestrictions) {
        $this->dietaryRestrictions = $dietaryRestrictions;
    }
}