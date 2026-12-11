<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Model
 *
 * RecipeStep.php
 *
 * The RecipeStep class represents a recipe step object in the MySous application.
 * It stores recipe step information including step ID, recipe ID, step number,
 * and the corresponding instruction. The class provides getter and setter methods
 * for accessing and modifying object properties. 
 *
 ******************************************************************************/

class RecipeStep {
    private $stepID, $recipeID, $stepNumber, $instruction;

    public function __construct($recipeID, $stepNumber, $instruction) {
        $this->recipeID = $recipeID;
        $this->stepNumber = $stepNumber;
        $this->instruction = $instruction;
    }

    public function getID() {
        return $this->stepID;
    }

    public function setID($stepID) {
        $this->stepID = $stepID;
    }

    public function getRecipeID() {
        return $this->recipeID;
    }

    public function setRecipeID($recipeID) {
        $this->recipeID = $recipeID;
    }

    public function getStepNumber() {
        return $this->stepNumber;
    }

    public function setStepNumber($stepNumber) {
        $this->stepNumber = $stepNumber;
    }

    public function getInstruction() {
        return $this->instruction;
    }

    public function setInstruction($instruction) {
        $this->instruction = $instruction;
    }
}