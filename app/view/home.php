<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * home.php
 *
 * This view displays the home page. For guest users, it displays a hero section
 * followed by a preview of the browse recipes page and a "How MySous Works" 
 * section. For authenticated users, it displays previews of their recipes, 
 * their favourites, and the browse recipes page. 
 *
 ******************************************************************************/

 $cardAction = 'favourite';

include __DIR__ . '/layout/header.php'; ?>

<main>
    <?php if ($userID === null): ?>
        <section class="homeHero">
            <div class="homeHeroContent">
                <h1 id="homeHeroTitle">Meet your new kitchen companion.</h1>

                <p>
                    Follow recipes step-by-step. When you're ready to move on,
                    just say "next."
                </p>

                <a class="homeHeroLink" href="index.php?action=browse">
                    Explore recipes <span>&rarr;</span>
                </a>
            </div>

            <img class="homeHeroPhoto" src="resources/images/heroPhoto.png" alt="">
        </section>

    <?php else: ?>
        <h1 class="homeWelcome">
            Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>
        </h1>

        <section id="myRecipes" class="homePersonalSection">
            <div class="sectionHeading">
                <h2 id="myRecipesTitle">My Recipes</h2>

                <?php if (!empty($myRecipes)): ?>
                    <a href="index.php?action=my_recipes">
                        View all &rarr;
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($myRecipes)): ?>
                <p class="homeEmptyMessage">
                    You haven't uploaded any recipes yet.
                </p>

            <?php else: ?>
                <div class="recipeGrid homePersonalGrid">
                    <?php foreach (array_slice($myRecipes, 0, 3) as $recipe): ?>
                        <?php include __DIR__ . '/layout/recipeCard.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="homeRecipeActions">
                <a class="homeHeroLink homeAddRecipe" href="index.php?action=add_recipe">
                    <i class="fa-solid fa-plus"></i>
                    Add New Recipe
                </a>
            </div>
        </section>

        <?php if (!empty($favourites)): ?>
            <section id="favourites" class="homePersonalSection">
                <div class="sectionHeading">
                    <h2 id="favouritesTitle">Favourites</h2>
                    <a href="index.php?action=favourites">View all &rarr;</a>
                </div>

                <div class="recipeGrid homePersonalGrid">
                    <?php foreach (array_slice($favourites, 0, 3) as $recipe): ?>
                        <?php include __DIR__ . '/layout/recipeCard.php'; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>

    <section id="browseRecipes">
        <div class="sectionHeading">
            <h2>Browse Recipes</h2>
            <a href="index.php?action=browse">View all &rarr;</a>
        </div>

        <div class="recipeGrid recipeGridPreview">
            <?php foreach ($recipes as $recipe): ?>
                <?php include __DIR__ . '/layout/recipeCard.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($userID === null): ?>
        <section class="howItWorks">
            <h2 id="howItWorksTitle">How MySous Works</h2>

            <ol class="howItWorksSteps">
                <li class="howItWorksStep">
                    <i class="fa-brands fa-readme howItWorksIcon"></i>

                    <div>
                        <h3>1. Choose a recipe</h3>
                        <p>
                            Find something you'd like to cook, review the
                            recipe, and grab your ingredients.
                        </p>
                    </div>
                </li>

                <li class="howItWorksStep">
                    <i class="fa-solid fa-kitchen-set howItWorksIcon"></i>

                    <div>
                        <h3>2. Cook at your own pace</h3>
                        <p>
                            In Cooking Mode, each instruction stays on screen
                            until you're ready to move on.
                        </p>
                    </div>
                </li>

                <li class="howItWorksStep">
                    <i class="fa-solid fa-microphone howItWorksIcon"></i>

                    <div>
                        <h3>3. Use your voice</h3>
                        <p>
                            Say "next" to continue, even with flour on your
                            fingers.
                        </p>
                    </div>
                </li>
            </ol>
        </section>
    <?php endif; ?>
</main>

<?php if ($userID !== null): ?>
    <script src="resources/javascript/favourites.js" defer></script>
<?php endif; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>