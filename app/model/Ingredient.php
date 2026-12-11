<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Model
 *
 * Ingredient.php
 *
 * The Ingredient class represents an ingredient object in the MySous application.
 * It stores ingredient information including ingredient ID, recipe ID, ingredient
 * name, amount, unit, and position (in the recipe steps). The class provides
 * getter and setter methods for accessing and modifying object properties. 
 *
 ******************************************************************************/

class Ingredient {
    private $ingredientID, $recipeID, $name, $amount, $unit, $position;

    public function __construct($recipeID, $name, $amount, $unit, $position) {
        $this->recipeID = $recipeID;
        $this->name = $name;
        $this->amount = $amount;
        $this->unit = $unit;
        $this->position = $position;
    }

    public function getID() {
        return $this->ingredientID;
    }

    public function setID($ingredientID) {
        $this->ingredientID = $ingredientID;
    }

    public function getRecipeID() {
        return $this->recipeID;
    }

    public function setRecipeID($recipeID) {
        $this->recipeID = $recipeID;
    }

    public function getName() {
        return $this->name;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function getAmount() {
        return $this->amount;
    }


    public function setAmount($amount) {
        $this->amount = $amount;
    }

    public function getUnit() {
        return $this->unit;
    }

    public function setUnit($unit) {
        $this->unit = $unit;
    }

    public function getPosition() {
        return $this->position;
    }

    public function setPosition($position) {
        $this->position = $position;
    }

}