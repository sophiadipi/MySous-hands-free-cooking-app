/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous
 *
 * cookingMode.js
 *
 * This script handles cooking mode functionality including displaying recipe
 * steps, reading them out loud, navigating through the recipe, and accepting
 * spoken commands.
 *
 ******************************************************************************/

'use strict';

// Read recipe instructions stored in the page as JSON
const instructions = JSON.parse(document.getElementById('cookingInstructions').textContent);

const instructionText = document.getElementById('cookingInstruction');
const progressText = document.getElementById('cookingProgressText');
const progress = document.getElementById('cookingProgress');
const previousButton = document.getElementById('previousStep');
const nextButton = document.getElementById('nextStep');
const readButton = document.getElementById('readStep');

let readButtonLabel = null;

if (readButton) {
    readButtonLabel = readButton.querySelector('span');
}

const voiceToggle = document.getElementById('voiceNavigation');
const autoReadToggle = document.getElementById('automaticReading');
const voiceStatus = document.getElementById('voiceStatus');
const readingStatus = document.getElementById('readingStatus');
const ingredientsDialog = document.getElementById('ingredientsDialog');
const helpDialog = document.getElementById('helpDialog');
const exitDialog = document.getElementById('exitDialog');

// Check if browser supports reading aloud
const supportsReading = 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;

const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
const synth = window.speechSynthesis;

// Track step, speech activity, and microphone restart state
let currentStep = 0;
let finished = false;
let reading = false;
let leaving = false;
let recognition = null;
let recognitionRunning = false;
let restartTimer = null;
let speechVersion = 0;

// Store progress separately for each recipe
const progressStorageKey = 'mysous:cookingProgress:' + document.getElementById('confirmExit').href;

/* Saves the user's current place in the recipe */
function saveCookingProgress() {
    try {
        const cookingProgress = {currentStep: currentStep, finished: finished};
        const progressJSON = JSON.stringify(cookingProgress);

        sessionStorage.setItem(progressStorageKey, progressJSON);
    } catch (error) {}
}

/* Restores the user's position in the recipe (e.g., after refreshing the page) */
function restoreCookingProgress() {
    try {
        const savedProgress = sessionStorage.getItem(progressStorageKey);

        if (savedProgress === null) {
            return;
        }

        const saved = JSON.parse(savedProgress);

        if (saved === null || typeof saved !== 'object') {
            return;
        }

        if (!Number.isInteger(saved.currentStep)) {
            return;
        }

        // Ensure the saved step still exists in this recipe
        if (saved.currentStep < 0 || saved.currentStep >= instructions.length) {
            return;
        }

        if (typeof saved.finished !== 'boolean') {
            return;
        }

        currentStep = saved.currentStep;
        finished = false;

        if (saved.finished && currentStep === instructions.length - 1) {
            finished = true;
        }
    } catch (error) {}
}

/* Deletes the stored cooking progress */
function clearCookingProgress() {
    try {
        sessionStorage.removeItem(progressStorageKey);
    } catch (error) {}
}

/* Checks if a dialog is open */
function dialogIsOpen() {
    return ingredientsDialog.open || helpDialog.open || exitDialog.open;
}

/* Checks if voice recognition is currently allowed */
function canListen() {
    if (recognition === null || !voiceToggle.checked) {
        return false;
    }

    if (reading || finished || leaving || document.hidden) {
        return false;
    }

    if (helpDialog.open || exitDialog.open) {
        return false;
    }

    return true;
}

/* Describes the current microphone state */
function updateVoiceStatus() {
    if (!voiceToggle || !recognition) {
        return;
    }

    if (!voiceToggle.checked) {
        voiceStatus.textContent = 'Listen for spoken commands.';
    } else if (helpDialog.open || exitDialog.open || reading) {
        voiceStatus.textContent = 'Listening paused.';
    } else if (recognitionRunning) {
        voiceStatus.textContent = 'Listening…';
    } else {
        voiceStatus.textContent = '...';
    }
}

/* Stops the microphone from listening for voice commands */
function stopListening() {
    // Cancel any scheduled mic restart
    window.clearTimeout(restartTimer);
    restartTimer = null;

    if (recognition && recognitionRunning) {
        recognition.abort();
    }
}

/* Starts listening for spoken commands */
function startListening() {
    window.clearTimeout(restartTimer);
    restartTimer = null;

    // Avoid starting if recognition is paused or running
    if (!canListen() || recognitionRunning) {
        return;
    }

    try {
        recognition.start();
        recognitionRunning = true;
        updateVoiceStatus();
    } catch (error) {
        voiceToggle.checked = false;
        voiceStatus.textContent ='Could not start the microphone. Try turning voice navigation on again.';
    }
}

/* Delays speech recognition restart to let the previous operation finish */
function scheduleListening() {
    window.clearTimeout(restartTimer);

    if (canListen()) {
        restartTimer = window.setTimeout(startListening, 350);
    }
}

/* Stops reading aloud and updates state and button */
function stopReading() {
    speechVersion++;
    reading = false;

    if (supportsReading) {
        synth.cancel();
    }

    if (readButtonLabel) {
        readButtonLabel.textContent = 'Read Aloud';
    }
}

/* Reads the current instruction and pauses voice recognition */
function readCurrentStep() {
    // Ensure reading is allowed
    if (!supportsReading || dialogIsOpen() || leaving) {
        return;
    }

    // Stop previous speech and pause listening
    stopReading();
    reading = true;
    stopListening();

    // Update button
    if (readButtonLabel) {
        readButtonLabel.textContent = 'Stop Reading';
    }

    readingStatus.textContent = '';
    updateVoiceStatus();

    const version = speechVersion;
    const utterance = new SpeechSynthesisUtterance(instructionText.textContent.trim()
    );

    utterance.lang = 'en-US';

    // Reset reading controls and resume listening when speech finishes
    utterance.onend = function () {
        // Ignore events from older/canceled requests
        if (version !== speechVersion) {
            return;
        }

        reading = false;

        if (readButtonLabel) {
            readButtonLabel.textContent = 'Read Aloud';
        }

        updateVoiceStatus();
        scheduleListening();
    };

    // Display error and resume listening if reading fails
    utterance.onerror = function () {
        if (version !== speechVersion) {
            return;
        }

        reading = false;

        if (readButtonLabel) {
            readButtonLabel.textContent = 'Read Aloud';
        }

        readingStatus.textContent =
            'Could not read this instruction. Try Read Aloud again.';

        updateVoiceStatus();
        scheduleListening();
    };

    synth.speak(utterance);
}

/* Updates the instruction, progress, controls, and optional automatic reading */
function renderStep() {
    saveCookingProgress();

    stopReading();
    readingStatus.textContent = '';

    // Display completion screen and turn off voice navigation
    if (finished) {
        instructionText.textContent = 'You’re all done. Enjoy your meal!';
        progressText.textContent = 'Recipe complete';
        progress.value = instructions.length;

        previousButton.disabled = false;
        nextButton.disabled = false;
        nextButton.textContent = 'Exit';

        voiceToggle.checked = false;
        stopListening();
        updateVoiceStatus();
        return;
    }

    // Display current instruction and its position in the recipe
    instructionText.textContent = instructions[currentStep];

    progressText.textContent =
        'Step ' + (currentStep + 1) + ' of ' + instructions.length;

    progress.value = currentStep + 1;

    // Prevent moving back before the first instruction
    previousButton.disabled = currentStep === 0;
    nextButton.disabled = false;
    nextButton.textContent = 'Next →';

    // Read automatically when the toggle is on or resume listening if allowed
    if (autoReadToggle.checked) {
        readCurrentStep();
    } else {
        updateVoiceStatus();
        scheduleListening();
    }
}

/* Returns to the previous instruction or leaves the completion screen */
function previousStep() {
    if (dialogIsOpen()) {
        return;
    }

    // Return to final instruction if on completion screen
    if (finished) {
        finished = false;
    } else if (currentStep > 0) {
        currentStep--;
    } else {
        return;
    }

    renderStep();
}

/* Advances the instruction, marks completion, or exits after completion */
function nextStep() {
    if (dialogIsOpen()) {
        return;
    }

    // Exit to the recipe details page
    if (finished) {
        leaving = true;
        clearCookingProgress();
        stopListening();
        stopReading();

        window.location.href = document.getElementById('confirmExit').href;
        return;
    }

    if (currentStep < instructions.length - 1) {
        currentStep++;
    } else {
        finished = true;
    }

    renderStep();
}

/* Pauses speech and keeps speech recognition available for closing ingredients only */
function openDialog(dialog) {
    stopReading();

    // Show the "close" hint only when voice nav is enabled
    if (dialog === ingredientsDialog) {
        document.getElementById('ingredientsVoiceHint').hidden = !voiceToggle.checked;
    }

    dialog.showModal();

    if (dialog === ingredientsDialog) {
        scheduleListening();
    } else {
        stopListening();
    }

    updateVoiceStatus();
}

/* Updates microphone listening status and schedules listening restart */
function resumeListening() {
    updateVoiceStatus();
    scheduleListening();
}

// Open exit confirmation and help dialogs on click
document.getElementById('showExit').addEventListener('click', function () {
    openDialog(exitDialog);
});

document.getElementById('showHelp').addEventListener('click', function () {
    openDialog(helpDialog);
});

// Resume listening when a dialog closes
ingredientsDialog.addEventListener('close', resumeListening);
helpDialog.addEventListener('close', resumeListening);
exitDialog.addEventListener('close', resumeListening);

// Clear saved progress and stop listening and reading before exiting
document.getElementById('confirmExit').addEventListener('click', function () {
    leaving = true;
    clearCookingProgress();
    stopListening();
    stopReading();
});

// Enable cooking controls only when the recipe contains instructions
if (instructions.length > 0) {
    previousButton.addEventListener('click', previousStep);
    nextButton.addEventListener('click', nextStep);

    document.getElementById('showIngredients').addEventListener(
        'click',
        function () {
            openDialog(ingredientsDialog);
        }
    );

    // Use same button to start or stop reading out loud
    readButton.addEventListener('click', function () {
        if (reading) {
            stopReading();
            updateVoiceStatus();
            scheduleListening();
        } else {
            readCurrentStep();
        }
    });

    // Apply changes to automatic reading when toggle is clicked
    autoReadToggle.addEventListener('change', function () {
        if (autoReadToggle.checked) {
            readCurrentStep();
        } else {
            stopReading();
            updateVoiceStatus();
            scheduleListening();
        }
    });

    // Disable reading controls when speech synthesis is unavailable
    if (!supportsReading) {
        readButton.disabled = true;
        autoReadToggle.disabled = true;
        readingStatus.textContent = 'Reading aloud is not available in this browser.';
    }

    // Set up voice navigation when supported
    if (SpeechRecognition && window.isSecureContext) {
        recognition = new SpeechRecognition();
        recognition.lang = 'en-US';

        // Keep receiving commands without requiring another click
        recognition.continuous = true;
        recognition.interimResults = false;

        // Update state when recognition starts and stop if no longer allowed
        recognition.onstart = function () {
            recognitionRunning = true;

            if (!canListen()) {
                stopListening();
                return;
            }

            updateVoiceStatus();
        };

        // Restart listening when enabled; otherwise preserve the current status message
        recognition.onend = function () {
            recognitionRunning = false;

            if (voiceToggle.checked) {
                updateVoiceStatus();
                scheduleListening();
            }
        };

        // Turn off voice navigation and explain error
        recognition.onerror = function (event) {
            if (event.error === 'aborted' || event.error === 'no-speech') {
                return;
            }

            voiceToggle.checked = false;
            stopListening();

            voiceStatus.textContent = 'Voice navigation could not start or was interrupted. ' +
                'Check your microphone permissions and connection, then try again.';
        };

        // Read the most likely match from each new final speech result
        recognition.onresult = function (event) {
            if (!canListen()) {
                return;
            }

            for (let i = event.resultIndex; i < event.results.length; i++) {
                if (!event.results[i].isFinal) {
                    continue;
                }

                const result = event.results[i];
                const alternative = result[0];
                let command = alternative.transcript;

                command = command.toLowerCase();
                command = command.replace(/[.,!?]/g, '');
                command = command.trim();
                command = command.replace(/\s+/g, ' ');

                // Only accept "close" while the ingredients dialog is open
                if (ingredientsDialog.open) {
                    // Discovered close was often not recognized; added clothes and it worked
                    if (command === 'close' || command === 'clothes') {
                        ingredientsDialog.close();
                    }

                    return;
                }

                // Perform matching action
                if (command === 'next' || command === 'next step') {
                    nextStep();
                    return;
                }

                if (command === 'back' || command === 'previous step') {
                    previousStep();
                    return;
                }

                if (command === 'repeat' || command === 'read') {
                    readCurrentStep();
                    return;
                }

                if (command === 'ingredients') {
                    openDialog(ingredientsDialog);
                    return;
                }
            }
        };

        // Start or stop listening when voice navigation toggle is changed
        voiceToggle.addEventListener('change', function () {
            if (voiceToggle.checked) {
                if (finished) {
                    voiceToggle.checked = false;
                    voiceStatus.textContent =
                        'The recipe is complete. Use Previous to return to the last step.';
                    return;
                }

                updateVoiceStatus();
                startListening();
            } else {
                stopListening();
                updateVoiceStatus();
            }
        });
    } else {
        // Disable voice navigation when unavailable
        voiceToggle.disabled = true;
        voiceStatus.textContent = 'Voice navigation is unavailable. Use Previous and Next.';
    }
}

// Stop microphone and speech activity when the cooking page is hidden
document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
        if (voiceToggle) {
            voiceToggle.checked = false;
        }

        stopListening();
        stopReading();
        updateVoiceStatus();
    }
});

// Stop speech services when leaving the page
window.addEventListener('pagehide', function () {
    leaving = true;
    stopListening();
    stopReading();
});

// Get saved progress and display instruction after setting up controls
if (instructions.length > 0) {
    restoreCookingProgress();
    renderStep();

    if (!supportsReading) {
        readingStatus.textContent = 'Reading aloud is not available in this browser.';
    }
}