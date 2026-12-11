<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * browse.php
 *
 * This file acts as the view for the Browse Recipes page of the MySous
 * application. It displays recipes and includes a search bar and filter
 * dropdowns so users can narrow results.
 *
 ******************************************************************************/

include __DIR__ . '/layout/header.php'; ?>

<main class="browsePage">
    <div class="browseIntro">
        <h1>What are we making today?</h1>
    </div>

    <form class="browseFilters" method="get" action="index.php">
        <input type="hidden" name="action" value="browse">

        <div class="browseSearch">
            <label for="recipeSearch">Search recipes</label>
            <input id="recipeSearch" type="search" name="query"
                placeholder="Search by recipe name…"
                value="<?php echo htmlspecialchars($search); ?>">
        </div>

        <div class="browseFilterRow">
            <div>
                <span class="categoryFilterLabel" id="categoriesLabel">
                    Category
                </span>

                <details class="categoryFilter">
                    <summary>
                        <span id="categoriesSummary">
                            <?php if (empty($selectedCats)): ?>
                                All categories
                            <?php else: ?>
                                <?php echo count($selectedCats) ?> selected
                            <?php endif; ?>
                        </span>
                    </summary>

                    <fieldset class="categoryOptions">
                        <?php foreach ($categories as $label): ?>
                            <label class="categoryOption">
                                <input type="checkbox" name="categories[]"
                                    value="<?php echo htmlspecialchars($label); ?>"
                                    <?php if (in_array($label, $selectedCats, true)): ?>
                                        checked
                                    <?php endif; ?>
                                >
                                <span><?php echo htmlspecialchars($label); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                </details>
            </div>

            <div>
                <span class="categoryFilterLabel" id="dietaryLabel">
                    Dietary preferences
                </span>

                <details class="categoryFilter">
                    <summary>
                        <span id="dietarySummary">
                            <?php if (empty($selectedDiets)): ?>
                                No preferences
                            <?php else: ?>
                                <?php echo count($selectedDiets); ?> selected
                            <?php endif; ?>
                        </span>
                    </summary>

                    <fieldset class="categoryOptions">
                        <?php foreach ($dietaryRestrictions as $label): ?>
                            <label class="categoryOption">
                                <input type="checkbox" name="dietary_restrictions[]"
                                    value="<?php echo htmlspecialchars($label); ?>"
                                    <?php if (in_array($label, $selectedDiets, true)): ?>
                                        checked
                                    <?php endif; ?>
                                >
                                <span><?php echo htmlspecialchars($label); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                </details>
            </div>

            <button type="submit">Apply</button>

            <?php if ($hasFilters): ?>
                <a class="browseClear" href="index.php?action=browse">
                    Clear filters
                </a>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($totalRecipes > 0): ?>
        <p class="browseResultCount">
            Showing <?php echo $firstRecipe ?>-<?php echo $lastRecipe; ?> of
            <?php echo $totalRecipes; ?>

            <?php if ($totalRecipes === 1): ?>
                recipe
            <?php else: ?>
                recipes
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <?php if (empty($recipes)): ?>
        <?php if ($hasFilters): ?>
            <p>No recipes match your search.</p>
        <?php else: ?>
            <p>No recipes available to display yet.</p>
        <?php endif; ?>

    <?php else: ?>
        <div class="recipeGrid browseGrid">
            <?php $cardAction = 'favourite'; ?>

            <?php foreach ($recipes as $recipe): ?>
                <?php include __DIR__ . '/layout/recipeCard.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="browsePagination">
            <?php if ($currentPage > 1): ?>
                <a href="<?php echo htmlspecialchars($previousPageURL) ?>">
                    &larr; Previous
                </a>
            <?php else: ?>
                <span class="paginationDisabled">
                    &larr; Previous
                </span>
            <?php endif; ?>

            <div class="paginationNumbers">
                <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                    <?php
                        $pageParams = $paginationParams;
                        $pageParams['page'] = $page;
                        $pageURL = 'index.php?' . http_build_query($pageParams);
                    ?>

                    <?php if ($page === $currentPage): ?>
                        <span class="paginationCurrent"><?php echo $page; ?></span>

                    <?php else: ?>
                        <a href="<?php echo htmlspecialchars($pageURL); ?>">
                            <?php echo $page; ?>
                        </a>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>

            <?php if ($currentPage < $totalPages): ?>
                <a href="<?php echo htmlspecialchars($nextPageURL); ?>">
                    Next &rarr;
                </a>
            <?php else: ?>
                <span class="paginationDisabled">Next &rarr;</span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</main>

<script src="resources/javascript/browseFilters.js" defer></script>
<script src="resources/javascript/favourites.js" defer></script>

<?php include __DIR__ . '/layout/footer.php'; ?>