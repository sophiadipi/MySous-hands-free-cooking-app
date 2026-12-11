<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * cook.php
 * 
 * This file acts as the view for Cooking Mode. It displays the cooking mode 
 * screen including recipe steps, dictation and voice controls, an ingredients
 * dialogue, and a progress bar. There is also a help dialogue for users to refer 
 * to for information on how cooking mode works and the accepted voice controls. 
 * 
 ******************************************************************************/

$instructions = [];

foreach ($steps as $step) {
    $instructions[] = $step->getInstruction();
}

$instructionJSON = json_encode($instructions, JSON_HEX_TAG | JSON_THROW_ON_ERROR);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo htmlspecialchars($pageTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="resources/images/branding/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="resources/css/main.css">
</head>

<body class="cookingBody">
    <main class="cookingScreen">
        <div class="cookingTop">
            <button type="button" class="cookingTextButton" id="showExit">
                &larr; Exit Cooking Mode
            </button>

            <button type="button" class="cookingTextButton" id="showHelp">
                <i class="fa-solid fa-circle-info"></i> Help
            </button>
        </div>

        <div class="cookingHeading">
            <h1><?php echo htmlspecialchars($recipe->getName()); ?></h1>

            <?php if (!empty($steps)): ?>
                <p id="cookingProgressText">Step 1 of <?php echo count($steps) ?></p>

                <progress id="cookingProgress" value="1" max="<?php echo count($steps) ?>"></progress>
            <?php endif; ?>
        </div>

        <?php if (empty($steps)): ?>
            <p>No instructions have been added for this recipe yet.</p>
        <?php else: ?>
            <section class="cookingStep">
                <p id="cookingInstruction">
                    <?php echo htmlspecialchars($instructions[0]); ?>
                </p>
            </section>

            <div class="cookingBottom">
                <div class="cookingTools">
                    <button type="button" id="readStep">
                    <i class="fa-solid fa-volume-high"></i> <span>Read Aloud</span>
                    </button>

                    <button type="button" id="showIngredients">Ingredients</button>
                </div>

                <div class="cookingSettings">
                    <label class="cookingSetting">
                        <span>
                            <strong>Voice navigation</strong>
                            <span id="voiceStatus">Listen for spoken commands.</span>
                        </span>

                        <input type="checkbox" id="voiceNavigation">
                    </label>

                    <label class="cookingSetting">
                        <span>
                            <strong>Read steps aloud automatically</strong>
                            <span>Read each step when you move to it.</span>
                        </span>

                        <input type="checkbox" id="automaticReading">
                    </label>
                </div>

                <div class="cookingMessages">
                    <p id="readingStatus"></p>

                    <p class="cookingCommandHint">
                        When voice navigation is on, say "next", 
                        "back", "read", "repeat", or "ingredients".
                    </p>
                </div>

                <div class="cookingNavigation">
                    <button type="button" id="previousStep" disabled>
                        &larr; Previous
                    </button>

                    <button type="button" id="nextStep">
                        Next &rarr;
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <dialog
        class="cookingDialog cookingHelpDialog" id="ingredientsDialog">
        <div class="cookingHelpHeader">
            <h2 id="ingredientsDialogTitle">Ingredients</h2>

            <form method="dialog">
                <button type="submit" class="cookingDialogClose">
                    &times;
                </button>
            </form>
        </div>

        <div class="cookingHelpContent">
            <p id="ingredientsVoiceHint" hidden>
                <strong>Say "close" to return to the instructions.</strong>
            </p>

            <?php if (empty($ingredients)): ?>
                <p>No ingredients have been added yet.</p>
            <?php else: ?>
                <ul class="cookingIngredientList">
                    <?php foreach ($ingredients as $ingredient): ?>
                        <?php
                            $parts = [];
                            $amount = $ingredient->getAmount();
                            $unit = $ingredient->getUnit();

                            if ($amount !== null && $amount !== '') {
                                $parts[] = $amount;
                            }

                            if ($unit !== null && $unit !== '') {
                                $parts[] = $unit;
                            }

                            $parts[] = $ingredient->getName();
                        ?>

                        <li>
                            <?php echo htmlspecialchars(implode(' ', $parts)); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </dialog>

    <dialog
        class="cookingDialog cookingHelpDialog" id="helpDialog">
        <div class="cookingHelpHeader">
            <h2 id="helpDialogTitle">Cooking Mode Guide</h2>

            <form method="dialog">
                <button type="submit" class="cookingDialogClose" autofocus>
                    &times;
                </button>
            </form>
        </div>

        <div class="cookingHelpContent">
            <section class="cookingHelpIntro">
                <h3>Voice commands</h3>

                <p>
                    Turn on <strong>Voice navigation</strong>, allow microphone
                    access, and wait for <strong>Listening…</strong>.
                </p>

                <table class="cookingHelpCommands">
                    <caption>Supported voice commands</caption>
                    <thead>
                        <tr>
                            <th scope="col">Say</th>
                            <th scope="col">To</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">"Next"</th>
                            <td>Move forward one step.</td>
                        </tr>
                        <tr>
                            <th scope="row">"Back"</th>
                            <td>Go back one step.</td>
                        </tr>
                        <tr>
                            <th scope="row">"Read"</th>
                            <td>Hear the current instruction.</td>
                        </tr>
                        <tr>
                            <th scope="row">"Repeat"</th>
                            <td>Repeat the current instruction.</td>
                        </tr>
                        <tr>
                            <th scope="row">"Ingredients"</th>
                            <td>Open the ingredient list.</td>
                        </tr>
                        <tr>
                            <th scope="row">"Close"</th>
                            <td>Close the ingredient list.</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="cookingHelpSection">
                <h3>Reading aloud</h3>

                <ul>
                    <li>
                        <strong>Read Aloud:</strong>
                        Click "Read Aloud" to hear the current instruction. To stop reading, press it again.
                    </li>
                    <li>
                        <strong>Automatic reading:</strong>
                        Turn the "Read steps automatically" toggle on to hear each instruction when you change steps.
                    </li>
                </ul>
            </section>

            <section class="cookingHelpSection">
                <h3>Ingredients &amp; exiting</h3>

                <ul>
                    <li>
                        Click <strong>Ingredients</strong> view the ingredient list.
                    </li>

                    <li>
                        Select <strong>Exit Cooking Mode</strong> to return to
                        the recipe details page. Choose <strong>Continue cooking</strong>
                        in the confirmation dialogue to stay.
                    </li>
                </ul>
            </section>

            <section class="cookingHelpSection">
                <h3>Having trouble?</h3>

                <ul>
                    <li>
                        Check microphone permission and your internet connection.
                    </li>
                    <li>
                        Listening pauses while instructions are read aloud or dialogues are open. 
                    </li>
                    <li>
                        Voice support varies by browser and device.
                        You can always use the navigation buttons.
                    </li>
                </ul>
            </section>
        </div>
    </dialog>

    <dialog class="cookingDialog cookingExitDialog" id="exitDialog">
        <h2 id="exitDialogTitle">Exit cooking mode?</h2>
        <p id="exitDialogDescription">
            You'll lose your recipe progress.
        </p>

        <form method="dialog">
            <button type="submit" class="cookingPrimaryButton" autofocus>
                Continue cooking
            </button>
        </form>

        <a class="cookingExitLink" id="confirmExit" 
            href="index.php?action=recipe&amp;id=<?php echo (int) $recipe->getID(); ?>"
        >
            Exit
        </a>
    </dialog>

    <script type="application/json" id="cookingInstructions"><?php echo $instructionJSON ?></script>
    <script src="resources/javascript/cookingMode.js" defer></script>
</body>
</html>