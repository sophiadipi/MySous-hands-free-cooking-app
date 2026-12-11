-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2026 at 12:47 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mysous`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`) VALUES
(2, 'Appetizers & Snacks'),
(9, 'Beverages'),
(7, 'Bread'),
(1, 'Breakfast & Brunch'),
(10, 'Condiments & Sauces'),
(8, 'Desserts'),
(5, 'Main Dishes'),
(4, 'Salads'),
(6, 'Side Dishes'),
(3, 'Soups and Stews');

-- --------------------------------------------------------

--
-- Table structure for table `dietary_restrictions`
--

CREATE TABLE `dietary_restrictions` (
  `dietary_restriction_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dietary_restrictions`
--

INSERT INTO `dietary_restrictions` (`dietary_restriction_id`, `name`) VALUES
(4, 'Dairy-Free'),
(1, 'Gluten-Free'),
(5, 'Nut-Free'),
(2, 'Vegan'),
(3, 'Vegetarian');

-- --------------------------------------------------------

--
-- Table structure for table `favourites`
--

CREATE TABLE `favourites` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `recipe_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `ingredient_id` int(10) UNSIGNED NOT NULL,
  `recipe_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `amount` varchar(30) DEFAULT NULL,
  `unit` varchar(30) DEFAULT NULL,
  `position` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`ingredient_id`, `recipe_id`, `name`, `amount`, `unit`, `position`) VALUES
(1, 1, 'ripe bananas', '4', NULL, 1),
(2, 1, 'sugar', '1 1/4', 'cups', 2),
(3, 1, 'salted butter, softened', '1/2', 'cup', 3),
(4, 1, 'eggs', '2', NULL, 4),
(5, 1, 'buttermilk', '1/2', 'cup', 5),
(6, 1, 'vanilla', '1', 'teaspoon', 6),
(7, 1, 'all-purpose flour', '2 1/2', 'cups', 7),
(8, 1, 'baking soda', '1', 'teaspoon', 8),
(9, 1, 'salt', '1', 'teaspoon', 9),
(10, 1, 'semi-sweet chocolate chips', '1', 'cup', 10),
(11, 2, 'unsalted butter', '1/2', 'cup', 1),
(12, 2, 'egg yolks', '3', NULL, 2),
(13, 2, 'lemon juice', '1', 'tablespoon', 3),
(14, 2, 'salt', '1/4', 'teaspoon', 4),
(15, 2, 'English muffins', '2', NULL, 5),
(16, 2, 'Canadian bacon', '4', 'slices', 6),
(17, 2, 'large eggs', '4', NULL, 7),
(18, 2, 'white vinegar', '1', 'tablespoon', 8),
(19, 3, 'dates', '16', NULL, 1),
(20, 3, 'goat cheese', '4', 'ounces', 2),
(21, 3, 'thin-cut bacon', '8', 'slices', 3),
(22, 4, 'mixed greens', '6', 'cups', 1),
(23, 4, 'apple', '1', NULL, 2),
(24, 4, 'pear', '1', NULL, 3),
(25, 4, 'dried cranberries', '1/3', 'cup', 4),
(26, 4, 'blue cheese, crumbled', '1/2', 'cup', 5),
(27, 4, 'salted pecans', '1/2', 'cup', 6),
(28, 4, 'olive oil', '1/2', 'cup', 7),
(29, 4, 'fresh lime juice', '1/4', 'cup', 8),
(30, 4, 'honey', '2', 'tablespoons', 9),
(31, 4, 'Dijon mustard', '1', 'teaspoon', 10),
(32, 4, 'salt', '1', 'teaspoon', 11),
(33, 4, 'black pepper', '1/2', 'teaspoon', 12),
(34, 5, 'olive oil', '1', 'tablespoon', 1),
(35, 5, 'medium onions, finely chopped', '2', NULL, 2),
(36, 5, 'carrots, trimmed and finely chopped', '2', NULL, 3),
(37, 5, 'celery, finely chopped', '2', 'stalks', 4),
(38, 5, 'garlic, finely chopped', '2', 'cloves', 5),
(39, 5, 'rosemary, leaves stripped and finely chopped', '2-3', 'sprigs', 6),
(40, 5, 'ground beef', '500', 'grams', 7),
(41, 5, 'plum tomatoes', '2', '400 gram cans', 8),
(42, 5, 'fresh basil', '1', 'small pack', 9),
(43, 5, 'dried oregano', '1', 'teaspoon', 10),
(44, 5, 'fresh bay leaves', '2', NULL, 11),
(45, 5, 'tomato paste', '2', 'tablespoons', 12),
(46, 5, 'beef stock cube', '1', NULL, 13),
(47, 5, 'red wine', '125', 'millilitres', 14),
(48, 5, 'cherry tomatoes, halved', '6', NULL, 15),
(49, 5, 'Parmesan, grated, plus extra to serve', '75', 'grams', 16),
(50, 5, 'spaghetti', '400', 'grams', 17),
(51, 6, 'cooked sushi rice', '4-5', 'cups', 1),
(52, 6, 'extra-firm tofu', '14', 'ounces', 2),
(53, 6, 'gluten-free tamari, for the glaze', '3', 'tablespoons', 3),
(54, 6, 'maple syrup, for the glaze', '3', 'tablespoons', 4),
(55, 6, 'sriracha, for the glaze', '1-2', 'tablespoons', 5),
(56, 6, 'minced garlic', '1', 'teaspoon', 6),
(57, 6, 'vegan mayonnaise', '1/2', 'cup', 7),
(58, 6, 'sriracha, for the sauce', '1-2', 'tablespoons', 8),
(59, 6, 'tomato paste, optional', '1', 'tablespoon', 9),
(60, 6, 'maple syrup, for the sauce', '2', 'teaspoons', 10),
(61, 6, 'rice vinegar', '1', 'teaspoon', 11),
(62, 6, 'gluten-free tamari, for the sauce', '1', 'teaspoon', 12),
(63, 6, 'freshly grated ginger', '1', 'teaspoon', 13),
(64, 6, 'avocado oil or olive oil', '2', 'tablespoons', 14),
(65, 6, 'salt', '1/4', 'teaspoon', 15),
(66, 6, 'ground black pepper', '1/4', 'teaspoon', 16),
(67, 6, 'shelled edamame, cooked', '2', 'cups', 17),
(68, 6, 'English cucumber, thinly sliced', '1', NULL, 18),
(69, 6, 'avocados, diced', '1-2', NULL, 19),
(70, 6, 'gluten-free crispy onions', '1/4', 'cup', 20),
(71, 6, 'cilantro leaves', '1/2', 'cup', 21),
(72, 6, 'sliced green onions', '1/2', 'cup', 22),
(73, 7, 'butter', '1/2', 'tablespoon', 1),
(74, 7, 'celery, diced', '2', 'stalks', 2),
(75, 7, 'large carrots, diced', '3-4', NULL, 3),
(76, 7, 'garlic, minced', '1', 'clove', 4),
(77, 7, 'chicken stock or broth', '10', 'cups', 5),
(78, 7, 'salt, to taste', '1', 'teaspoon', 6),
(79, 7, 'freshly ground black pepper, to taste', '1/2', 'teaspoon', 7),
(80, 7, 'dried rosemary', '1/8', 'teaspoon', 8),
(81, 7, 'dried thyme', '1/8', 'teaspoon', 9),
(82, 7, 'crushed red pepper flakes', '1/8', 'teaspoon', 10),
(83, 7, 'dry egg noodles or other short pasta (or use 1 batch of uncooked homemade egg noodles)', '4', 'cups', 11),
(84, 7, 'cooked rotisserie chicken, shredded or chopped', '3', 'cups', 12),
(85, 8, 'whole or 2% milk', '4', 'cups', 1),
(86, 8, 'unsweetened cocoa powder', '1/4', 'cup', 2),
(87, 8, 'granulated sugar', '1/4', 'cup', 3),
(88, 8, 'semisweet chocolate chips, or chopped chocolate', '1/2', 'cup', 4),
(89, 8, 'pure vanilla extract', '1/4', 'teaspoon', 5),
(90, 8, 'salt (optional)', '1', 'pinch', 6),
(91, 8, 'whipped cream (optional)', NULL, NULL, 7),
(92, 8, 'marshmallows (optional)', NULL, NULL, 8),
(93, 9, 'almond milk', '2', 'cups', 1),
(94, 9, 'banana', '1', NULL, 2),
(95, 9, 'frozen mango', '1', 'cup', 3),
(96, 9, 'frozen pineapple', '1', 'cup', 4),
(97, 9, 'baby spinach', '1', 'cup', 5),
(98, 9, 'hemp seeds, chia seeds, or plant-based protein powder (optional)', '1', 'tablespoon', 6),
(99, 10, 'all-purpose flour or bread flour', '4', 'cups', 1),
(100, 10, 'kosher salt', '2-3', 'teaspoons', 2),
(101, 10, 'instant yeast', '2', 'teaspoons', 3),
(102, 10, 'lukewarm water', '2', 'cups', 4),
(103, 10, 'butter, for greasing the pans', NULL, NULL, 5),
(104, 10, 'olive oil, divided, plus a little extra to coat the dough', '4', 'tablespoons', 6),
(105, 10, 'fresh rosemary leaves (optional)', '1–2', 'teaspoons', 7),
(106, 10, 'flaky sea salt, for topping', NULL, NULL, 8),
(107, 11, 'finely grated cucumber', '1/2', 'cup', 1),
(108, 11, 'Greek yogurt', '1', 'cup', 2),
(109, 11, 'fresh lemon juice', '1', 'tablespoon', 3),
(110, 11, 'extra-virgin olive oil', '1/2', 'tablespoon', 4),
(111, 11, 'garlic, grated', '1', 'clove', 5),
(112, 11, 'sea salt', '1/4', 'teaspoon', 6),
(113, 11, 'chopped fresh dill', '1', 'tablespoon', 7),
(114, 12, 'pumpkin purée', '2', 'cups', 1),
(115, 12, 'granulated sugar', '1 1/2', 'cups', 2),
(116, 12, 'salted butter, melted and slightly cooled, for the batter', '1', 'cup', 3),
(117, 12, 'eggs', '4', NULL, 4),
(118, 12, 'vanilla extract, for the batter', '2', 'teaspoons', 5),
(119, 12, 'milk, for the batter', '1/2', 'cup', 6),
(120, 12, 'all-purpose flour', '3 1/2', 'cups', 7),
(121, 12, 'pumpkin pie spice', '4', 'teaspoons', 8),
(122, 12, 'ground cinnamon, for the batter (optional)', '1', 'teaspoon', 9),
(123, 12, 'baking soda', '2', 'teaspoons', 10),
(124, 12, 'baking powder', '1', 'teaspoon', 11),
(125, 12, 'salt', '1/4', 'teaspoon', 12),
(126, 12, 'salted butter, for the glaze', '3', 'tablespoons', 13),
(127, 12, 'icing sugar', '1', 'cup', 14),
(128, 12, 'maple syrup', '3', 'tablespoons', 15),
(129, 12, 'vanilla extract, for the glaze', '1/2', 'teaspoon', 16),
(130, 12, 'ground cinnamon, for the glaze (optional)', '1/4', 'teaspoon', 17),
(131, 12, 'milk, to thin the glaze if needed', '1-2', 'teaspoons', 18),
(132, 13, 'boneless, skinless chicken thighs or breasts', '1 1/2', 'pounds', 1),
(133, 13, 'olive oil, for the marinade', '1/4', 'cup', 2),
(134, 13, 'lemon', '1', NULL, 3),
(135, 13, 'garlic, minced', '4', 'cloves', 4),
(136, 13, 'dried oregano, for the marinade', '2', 'teaspoons', 5),
(137, 13, 'paprika', '1', 'teaspoon', 6),
(138, 13, 'salt, for the marinade', '1', 'teaspoon', 7),
(139, 13, 'ground pepper, for the marinade', '1/2', 'teaspoon', 8),
(140, 13, 'Yukon Gold or baby yellow potatoes', '1 1/2-2', 'pounds', 9),
(141, 13, 'olive oil, for the potatoes', '2', 'tablespoons', 10),
(142, 13, 'dried oregano, for the potatoes', '1', 'teaspoon', 11),
(143, 13, 'garlic powder', '1', 'teaspoon', 12),
(144, 13, 'salt and black pepper, for the potatoes', 'to taste', NULL, 13),
(145, 13, 'mixed greens', '4', 'cups', 14),
(146, 13, 'cherry tomatoes, halved', '1', 'cup', 15),
(147, 13, 'English cucumber, diced', '1', NULL, 16),
(148, 13, 'red onion, thinly sliced', '1/4', 'cup', 17),
(149, 13, 'Kalamata olives', '1/2', 'cup', 18),
(150, 13, 'crumbled feta cheese', '1/2', 'cup', 19),
(151, 13, 'tzatziki sauce, for serving', NULL, NULL, 20),
(152, 13, 'lemon wedges, for serving', NULL, NULL, 21),
(160, 19, 'Granny Smith apples, weighed before peeling and coring', '1', 'kilogram', 1),
(161, 19, 'all-purpose flour, for the filling', '1', 'tablespoon', 2),
(162, 19, 'white sugar, for the filling', '1/2', 'cup', 3),
(163, 19, 'lemon juice', '2', 'tablespoons', 4),
(164, 19, 'ground cinnamon, for the filling', '1/2', 'teaspoon', 5),
(165, 19, 'rolled oats', '1', 'cup', 6),
(166, 19, 'all-purpose flour, for the topping', '1', 'cup', 7),
(167, 19, 'loosely packed brown sugar, for the topping', '1', 'cup', 8),
(168, 19, 'baking powder', '1/2', 'teaspoon', 9),
(169, 19, 'ground cinnamon, for the topping', '1', 'teaspoon', 10),
(170, 19, 'unsalted butter, melted', '1/2', 'cup', 11),
(171, 19, 'salt', '1', 'pinch', 12),
(172, 19, 'vanilla ice cream, for serving (optional)', NULL, NULL, 13),
(173, 20, 'all-purpose flour', '2 1/4', 'cups', 1),
(174, 20, 'baking powder', '1', 'tablespoon', 2),
(175, 20, 'granulated sugar', '3', 'tablespoons', 3),
(176, 20, 'salt', '1/2', 'teaspoon', 4),
(177, 20, 'ground cinnamon', '1', 'teaspoon', 5),
(178, 20, 'large eggs, separated', '2', NULL, 6),
(179, 20, 'vegetable oil', '1/2', 'cup', 7),
(180, 20, 'milk', '2', 'cups', 8),
(181, 20, 'vanilla extract', '1', 'teaspoon', 9),
(182, 20, 'nonstick cooking spray, if recommended for your waffle iron', NULL, NULL, 10),
(183, 20, 'butter, syrup, powdered sugar, or other toppings (optional)', NULL, NULL, 11),
(184, 21, 'Brussels sprouts', '1', 'pound', 1),
(185, 21, 'olive oil', '2 1/2', 'tablespoons', 2),
(186, 21, 'sea salt', '3/4', 'teaspoon', 3),
(187, 21, 'maple syrup', '3', 'tablespoons', 4),
(188, 21, 'balsamic vinegar', '2', 'tablespoons', 5),
(189, 21, 'flaky sea salt, for garnish (optional)', NULL, NULL, 6),
(190, 22, 'salt, for pasta water and seasoning', 'to taste', NULL, 1),
(191, 22, 'large eggs, at room temperature', '2', NULL, 2),
(192, 22, 'large egg yolks, at room temperature', '2', NULL, 3),
(193, 22, 'grated Pecorino Romano, plus extra for serving', '1/3', 'packed cup', 4),
(194, 22, 'grated Parmesan', '1/3', 'packed cup', 5),
(195, 22, 'coarsely ground black pepper', 'to taste', NULL, 6),
(196, 22, 'olive oil', '1', 'tablespoon', 7),
(197, 22, 'guanciale, pancetta, or bacon, cut into short, thick pieces', '3 1/2', 'ounces', 8),
(198, 22, 'spaghetti', '12', 'ounces', 9),
(199, 23, 'coconut oil', '1', 'tablespoon', 1),
(200, 23, 'cumin seeds', '1', 'tablespoon', 2),
(201, 23, 'coriander seeds', '1', 'tablespoon', 3),
(202, 23, 'garlic, chopped, about 10 to 12 cloves', '1', 'head', 4),
(203, 23, 'crushed tomatoes', '1', '28-ounce can', 5),
(204, 23, 'fresh ginger, chopped', '2', 'tablespoons', 6),
(205, 23, 'ground turmeric', '1', 'tablespoon', 7),
(206, 23, 'sea salt', '2', 'teaspoons', 8),
(207, 23, 'dried brown lentils', '1', 'cup', 9),
(208, 23, 'cayenne powder (optional)', '1-2', 'teaspoons', 10),
(209, 23, 'water, plus more if needed', '2', 'cups', 11),
(210, 23, 'coconut milk', '1', '15-ounce can', 12),
(211, 23, 'cherry tomatoes', 'a few', 'handfuls', 13),
(212, 23, 'fresh cilantro, chopped', '1', 'cup', 14),
(213, 24, 'unsalted butter', '2', 'tablespoons', 1),
(214, 24, 'extra-virgin olive oil', '2', 'tablespoons', 2),
(215, 24, 'large yellow onions, thinly sliced', '2', NULL, 3),
(216, 24, 'shredded whole milk mozzarella', '2', 'cups', 4),
(217, 24, 'shredded Gruyere', '1/2', 'cup', 5),
(218, 24, 'chopped chives', '1/2', 'cup', 6),
(219, 24, 'fresh thyme leaves', '1', 'teaspoon', 7),
(220, 24, 'garlic powder', '1/2', 'teaspoon', 8),
(221, 24, 'kosher salt', '1/2', 'teaspoon', 9),
(222, 24, 'freshly ground black pepper', '1/2', 'teaspoon', 10),
(223, 24, 'low-sodium beef broth', '1/4', 'cup', 11),
(224, 24, 'cream cheese', '4', 'ounces', 12),
(225, 24, 'Worcestershire sauce', '2', 'tablespoons', 13),
(226, 24, 'small phyllo shells', '2', '1.9-ounce packages', 14),
(227, 25, 'boneless, skinless chicken breasts', '2 1/4-2 1/2', 'pounds', 1),
(228, 25, 'cornstarch, for coating the chicken', '1/4', 'cup', 2),
(229, 25, 'neutral oil, such as canola or avocado oil', '1-2', 'tablespoons', 3),
(230, 25, 'soy sauce, low-sodium if preferred', '1', 'cup', 4),
(231, 25, 'honey', '1/2', 'cup', 5),
(232, 25, 'Shaoxing wine', '1', 'tablespoon', 6),
(233, 25, 'sriracha (optional)', '1-2', 'tablespoons', 7),
(234, 25, 'mirin', '1', 'tablespoon', 8),
(235, 25, 'garlic, minced', '2', 'teaspoons', 9),
(236, 25, 'fresh ginger, minced', '1', 'teaspoon', 10),
(237, 25, 'cornstarch, for thickening the sauce', '1', 'tablespoon', 11),
(238, 25, 'water, for the cornstarch slurry', '2', 'tablespoons', 12),
(239, 25, 'broccoli, cut into florets', '1-2', 'heads', 13),
(240, 25, 'cooked white rice, for serving', 'as needed', NULL, 14),
(241, 25, 'green onions, sliced, for garnish', 'to taste', NULL, 15),
(242, 25, 'sesame seeds, for garnish', 'to taste', NULL, 16),
(243, 26, 'sweet Italian sausage', '1', 'pound', 1),
(244, 26, 'lean ground beef', '3/4', 'pound', 2),
(245, 26, 'minced onion', '1/2', 'cup', 3),
(246, 26, 'garlic, crushed', '2', 'cloves', 4),
(247, 26, 'crushed tomatoes', '1', '28-ounce can', 5),
(248, 26, 'tomato sauce', '2', '6.5-ounce cans', 6),
(249, 26, 'tomato paste', '2', '6-ounce cans', 7),
(250, 26, 'water', '1/2', 'cup', 8),
(251, 26, 'white sugar', '2', 'tablespoons', 9),
(252, 26, 'chopped fresh parsley, divided', '4', 'tablespoons', 10),
(253, 26, 'dried basil leaves', '1 1/2', 'teaspoons', 11),
(254, 26, 'salt, divided, or to taste', '1 1/2', 'teaspoons', 12),
(255, 26, 'Italian seasoning', '1', 'teaspoon', 13),
(256, 26, 'fennel seeds', '1/2', 'teaspoon', 14),
(257, 26, 'ground black pepper', '1/4', 'teaspoon', 15),
(258, 26, 'lasagna noodles', '12', NULL, 16),
(259, 26, 'ricotta cheese', '16', 'ounces', 17),
(260, 26, 'large egg', '1', NULL, 18),
(261, 26, 'mozzarella cheese, sliced', '3/4', 'pound', 19),
(262, 26, 'grated Parmesan cheese', '3/4', 'cup', 20),
(263, 27, 'whole rolled oats', '1/2', 'cup', 1),
(264, 27, 'chia seeds', '1', 'tablespoon', 2),
(265, 27, 'maple syrup, plus more for serving', '1/2', 'teaspoon', 3),
(266, 27, 'sea salt', '1', 'pinch', 4),
(267, 27, 'whole milk Greek yogurt (optional)', '1/4', 'cup', 5),
(268, 27, 'unsweetened almond milk', '2/3', 'cup', 6),
(269, 27, 'fruit or other preferred toppings (optional)', NULL, NULL, 7),
(270, 28, 'sweet potatoes, peeled and cut into 1/2-inch cubes', '6', 'cups', 1),
(271, 28, 'olive oil, for roasting', '2', 'tablespoons', 2),
(272, 28, 'paprika', '1 1/2', 'teaspoons', 3),
(273, 28, 'garlic powder', '1 1/2', 'teaspoons', 4),
(274, 28, 'salt, for roasting, or to taste', '3/4', 'teaspoon', 5),
(275, 28, 'black pepper, for roasting, or to taste', '1/4', 'teaspoon', 6),
(276, 28, 'uncooked quinoa', '1', 'cup', 7),
(277, 28, 'fresh baby spinach, coarsely chopped', '5', 'cups', 8),
(278, 28, 'large avocado, chopped', '1', NULL, 9),
(279, 28, 'dried sweetened cranberries', '1/3', 'cup', 10),
(280, 28, 'fresh basil, thinly sliced (optional)', '1/4', 'cup', 11),
(281, 28, 'large lemon, for 1 teaspoon zest and 3 tablespoons juice', '1', NULL, 12),
(282, 28, 'red wine vinegar', '4', 'tablespoons', 13),
(283, 28, 'Dijon mustard, gluten-free if needed', '1 1/2', 'tablespoons', 14),
(284, 28, 'dried oregano', '1/2', 'teaspoon', 15),
(285, 28, 'dried basil', '1', 'teaspoon', 16),
(286, 28, 'honey', '1', 'tablespoon', 17),
(287, 28, 'minced garlic', '1', 'teaspoon', 18),
(288, 28, 'olive oil, for the dressing', '1/2', 'cup', 19),
(289, 28, 'salt, for the dressing, or to taste', '1/2', 'teaspoon', 20),
(290, 28, 'black pepper, for the dressing, or to taste', '1/4', 'teaspoon', 21),
(291, 29, 'vine-ripened tomatoes, quartered', '4', NULL, 1),
(292, 29, 'small yellow onions, cut into wedges', '2', NULL, 2),
(293, 29, 'garlic, peeled', '6', 'cloves', 3),
(294, 29, 'serrano chili peppers, stems removed; use fewer for milder salsa', '3', NULL, 4),
(295, 29, 'vegetable oil', '1/4', 'cup', 5),
(296, 29, 'salt, or to taste', '2', 'teaspoons', 6),
(297, 29, 'ground cumin', '1', 'teaspoon', 7),
(298, 29, 'fresh cilantro', '1/4', 'cup', 8),
(299, 29, 'fresh lime juice, plus more to taste', '2', 'tablespoons', 9),
(300, 30, 'cooked salmon fillets, about 4 ounces each', '1-2', NULL, 1),
(301, 30, 'cooked rice', '2', 'cups', 2),
(302, 30, 'ice cube', '1', NULL, 3),
(303, 30, 'avocado, diced', '1/2', NULL, 4),
(304, 30, 'soy sauce, or to taste', '2', 'tablespoons', 5),
(305, 30, 'Kewpie mayonnaise, or to taste', '1-2', 'tablespoons', 6),
(306, 30, 'sriracha, or to taste (optional)', '2', 'teaspoons', 7),
(307, 30, 'kimchi (optional)', 'to taste', NULL, 8),
(308, 30, 'sesame seeds (optional)', 'to taste', NULL, 9),
(309, 30, 'roasted seaweed sheets (optional)', '12', NULL, 10),
(310, 31, 'small white potatoes', '1 1/2', 'pounds', 1),
(311, 31, 'extra-virgin olive oil', '1 1/2', 'tablespoons', 2),
(312, 31, 'garlic powder', '1/2', 'teaspoon', 3),
(313, 31, 'kosher salt, for seasoning', '1/2', 'teaspoon', 4),
(314, 31, 'freshly ground black pepper', '1/4', 'teaspoon', 5),
(315, 31, 'freshly grated Parmesan cheese', '1/4', 'cup', 6),
(316, 31, 'kosher salt, for the boiling water', '1', 'tablespoon', 7),
(317, 31, 'chopped fresh parsley, for serving (optional)', NULL, NULL, 8),
(318, 32, 'bubbly, active sourdough starter', '50-100', 'grams', 1),
(319, 32, 'warm water', '375', 'grams', 2),
(320, 32, 'bread flour', '500', 'grams', 3),
(321, 32, 'fine sea salt', '9-13', 'grams', 4),
(322, 32, 'rice flour or bread flour, for dusting', NULL, NULL, 5),
(323, 33, 'cream cheese, softened', '8', 'ounces', 1),
(324, 33, 'sour cream', '1', 'cup', 2),
(325, 33, 'fresh spinach leaves', '10', 'ounces', 3),
(326, 33, 'minced garlic', '1', 'teaspoon', 4),
(327, 33, 'salt', '1/2', 'teaspoon', 5),
(328, 33, 'ground black pepper', '1/4', 'teaspoon', 6),
(329, 33, 'grated Parmesan cheese', '1/2', 'cup', 7),
(330, 33, 'shredded mozzarella cheese, divided', '1 1/2', 'cups', 8),
(331, 33, 'chopped fresh parsley', '1', 'tablespoon', 9),
(332, 33, 'bread, crackers, and vegetables, for serving', NULL, NULL, 10),
(333, 33, 'cooking spray, for greasing the dish', NULL, NULL, 11),
(334, 34, 'fresh strawberries, stems removed', '1/2', 'pound', 1),
(335, 34, 'granulated sugar', '1 1/2', 'cups', 2),
(336, 34, 'water, divided', '4 1/2-5', 'cups', 3),
(337, 34, 'freshly squeezed lemon juice', '1 1/2', 'cups', 4),
(338, 34, 'ice, for serving', 'as needed', NULL, 5),
(339, 35, 'extra-virgin olive oil', '2', 'tablespoons', 1),
(340, 35, 'large onion, diced', '1', NULL, 2),
(341, 35, 'garlic, minced', '4', 'cloves', 3),
(342, 35, 'medium carrots, diced', '3', NULL, 4),
(343, 35, 'celery, diced', '3', 'stalks', 5),
(344, 35, 'medium potatoes, peeled and diced', '2', NULL, 6),
(345, 35, 'Italian seasoning', '2', 'teaspoons', 7),
(346, 35, 'vegetable broth, gluten-free if needed', '4', 'cups', 8),
(347, 35, 'water', '1', 'cup', 9),
(348, 35, 'diced tomatoes, with their juices', '2', '15-ounce cans', 10),
(349, 35, 'corn kernels, fresh or frozen', '1', 'cup', 11),
(350, 35, 'kidney beans, drained and rinsed', '1', '15-ounce can', 12),
(351, 35, 'bay leaf', '1', NULL, 13),
(352, 35, 'fresh parsley, chopped', '1/4', 'cup', 14),
(353, 35, 'freshly squeezed lemon juice, or to taste', '1', 'tablespoon', 15),
(354, 35, 'kosher salt, divided, or to taste', '1 1/2', 'teaspoons', 16),
(355, 35, 'freshly ground black pepper', 'to taste', NULL, 17);

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `recipe_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `servings` int(10) UNSIGNED DEFAULT NULL,
  `prep_time` int(10) UNSIGNED DEFAULT NULL,
  `cook_time` int(10) UNSIGNED DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`recipe_id`, `user_id`, `name`, `description`, `servings`, `prep_time`, `cook_time`, `image_path`, `is_public`) VALUES
(1, NULL, 'Chocolate Chip Banana Bread', 'A classic banana bread recipe from the 6th edition of the Betty Crocker Cookbook. Timeless, easy to follow, and delicious.', 24, 15, 60, 'resources/images/recipeImages/chocolateChipBananaBread.jpg', 1),
(2, NULL, 'Eggs Benedict', 'Toasted English muffins topped with Canadian bacon, poached eggs, and a homemade hollandaise sauce.', 2, 10, 15, 'resources/images/recipeImages/eggsBenedict.jpg', 1),
(3, NULL, 'Bacon-Wrapped Dates with Goat Cheese', 'Sweet dates stuffed with tangy goat cheese and wrapped in crisp bacon. The perfect sweet and salty snack.', 8, 10, 20, 'resources/images/recipeImages/baconWrappedDates.jpg', 1),
(4, NULL, 'Apple Pecan Salad', 'Mixed greens with apple, pear, dried cranberries, blue cheese, and candied pecans, served with a honey mustard lime dressing.', 4, 10, 0, 'resources/images/recipeImages/applePecanSalad.png', 1),
(5, NULL, 'Spaghetti Bolognese', 'Spaghetti with a slow-simmered beef and tomato sauce, and fresh basil. A true Italian classic that sure to become a household favourite.', 4, 25, 110, 'resources/images/recipeImages/spaghettiBolognese.jpg', 1),
(6, NULL, 'Sticky Glazed Tofu Bowl', 'Golden tofu in a sweet and spicy glaze, served over sushi rice with edamame, cucumber, and avocado.', 4, 20, 20, 'resources/images/recipeImages/tofuBowl.png', 1),
(7, NULL, 'Chicken Noodle Soup', 'A comforting chicken soup with carrots, celery, herbs, and egg noodles.', 8, 20, 20, 'resources/images/recipeImages/chickenNoodleSoup.png', 1),
(8, NULL, 'Homemade Hot Chocolate', 'Creamy hot chocolate made with cocoa powder, melted chocolate, and a splash of vanilla.', 4, 1, 5, 'resources/images/recipeImages/hotChocolate.jpg', 1),
(9, NULL, 'Mango, Pineapple, and Spinach Smoothie', 'A creamy tropical green smoothie with mango, pineapple, banana, and baby spinach. Healthy and delicious!', 2, 5, 0, 'resources/images/recipeImages/mangoPineappleSmoothie.jpg', 1),
(10, NULL, 'Focaccia Bread', 'A light, airy focaccia with a crisp olive oil crust. Makes 2 loaves. Plan for an overnight rise in the fridge and another 3 to 4 hours at room temperature before baking.', 16, 5, 30, 'resources/images/recipeImages/focaccia.jpg', 1),
(11, NULL, 'Tzatziki Sauce', 'A creamy Greek yogurt and cucumber sauce with lemon, garlic, and fresh dill. Perfect as a dip and goes well with many dishes.', 6, 5, 0, 'resources/images/recipeImages/tzatzikiSauce.png', 1),
(12, NULL, 'Pumpkin Spice Muffins with Brown Butter Maple Glaze', 'Soft pumpkin spice muffins finished with a nutty brown butter and maple glaze. Makes 24 standard muffins.', 24, 20, 22, 'resources/images/recipeImages/pumpkinMuffins.jpg', 1),
(13, NULL, 'Greek Chicken Bowls with Crispy Potatoes', 'Lemon-oregano chicken and crispy roasted potatoes over greens with cucumber, tomatoes, Kalamata olives, and feta. Finish with tzatziki. Allow an extra 20 to 30 minutes to marinate the chicken, or marinate it overnight.', 4, 15, 30, 'resources/images/recipeImages/greekChickenBowl.jpg', 1),
(19, NULL, 'Apple Crumble', 'Tender cinnamon apples beneath a golden oat crumble topping.', 8, 15, 40, 'resources/images/recipeImages/appleCrumble.jpeg', 1),
(20, NULL, 'Belgian Waffles', 'Golden Belgian waffles with crisp edges and a light, fluffy center. Requires a waffle iron.', 8, 15, 20, 'resources/images/recipeImages/belgianWaffles.jpg', 1),
(21, NULL, 'Crispy Brussels Sprouts with Maple Balsamic Glaze', 'Crispy, caramelized Brussels sprouts finished with a sweet and tangy maple-balsamic glaze. Includes oven and air-fryer methods.', 3, 15, 20, 'resources/images/recipeImages/brusselSprouts.jpg', 1),
(22, NULL, 'Spaghetti Carbonara', 'Spaghetti with guanciale, eggs, Pecorino Romano, Parmesan, and black pepper, tossed into a creamy sauce.', 4, 10, 20, 'resources/images/recipeImages/carbonara.png', 1),
(23, NULL, 'Coconut Lentil Curry', 'Brown lentils simmered with tomatoes, garlic, ginger, and toasted spices, finished with coconut milk, cherry tomatoes, and cilantro.', 4, 5, 55, 'resources/images/recipeImages/lentilCurry.jpg', 1),
(24, NULL, 'French Onion Dip Cups', 'Crisp phyllo shells filled with caramelized onions, cream cheese, mozzarella, and Gruyere.', 10, 5, 55, 'resources/images/recipeImages/frenchOnionCups.png', 1),
(25, NULL, 'Honey Garlic Chicken Rice Bowls', 'Chicken coated in a sticky honey garlic sauce, served over white rice with broccoli, green onions, and sesame seeds. Optional sriracha adds heat. Requires cooked rice.', 4, 10, 20, 'resources/images/recipeImages/honeyGarlicChickenBowl.png', 1),
(26, NULL, 'Lasagna', 'An Italian classic. Layers of lasagna noodles, sausage and beef tomato sauca, ricotta, mozzarella, and parmesan.', 12, 30, 150, 'resources/images/recipeImages/lasagna.jpg', 1),
(27, NULL, 'Overnight Oats', 'An easy make-ahead breakfast with rolled oats, chia seeds, almond milk, and maple syrup. Refrigerate overnight before serving. Optional toppings include fruit, granola, nut butter, or chocolate chips.', 1, 10, 0, 'resources/images/recipeImages/overnightOats.jpg', 1),
(28, NULL, 'Sweet Potato Quinoa Salad', 'Roasted sweet potatoes, quinoa, spinach, avocado, and cranberries tossed with a lemon-herb dressing.', 4, 25, 25, 'resources/images/recipeImages/quinoaSalad.png', 1),
(29, NULL, 'Roasted Tomato Salsa', 'A smoky roasted tomato salsa with onions, garlic, serrano peppers, cilantro, and lime.', 10, 15, 10, 'resources/images/recipeImages/salsa.jpg', 1),
(30, NULL, 'Salmon Rice Bowl', 'A quick salmon and rice bowl with avocado, mayonnaise, and soy sauce, plus optional sriracha, kimchi, and roasted seaweed. Inspired by Emily Mariko. Requires already-cooked salmon and rice.', 2, 2, 3, 'resources/images/recipeImages/salmonBowl.png', 1),
(31, NULL, 'Garlic Parmesan Smashed Potatoes', 'Small potatoes boiled until tender, smashed, and roasted with garlic and Parmesan until crisp outside and fluffy inside.', 4, 15, 45, 'resources/images/recipeImages/smashedPotatoes.png', 1),
(32, NULL, 'Sourdough Bread', 'A crusty sourdough loaf. Requires an active starter and a Dutch oven. Allow for several hours of room-temperature fermentationa and 12 to 48 hours of refrigeration.', 1, 25, 45, 'resources/images/recipeImages/sourdough.jpg', 1),
(33, NULL, 'Spinach Dip', 'A warm spinach dip with cream cheese, sour cream, Parmesan, and mozzarella, baked until golden.', 10, 10, 20, 'resources/images/recipeImages/spinachDip.jpg', 1),
(34, NULL, 'Strawberry Lemonade', 'Homemade strawberry lemonade with fresh strawberries, lemon juice, and a simple syrup.', 7, 10, 5, 'resources/images/recipeImages/strawberryLemonade.png', 1),
(35, NULL, 'Vegetable Soup', 'A hearty vegetable soup with potatoes, kidney beans, tomatoes, and corn, finished with fresh parsley and lemon juice.', 6, 10, 45, 'resources/images/recipeImages/vegetableSoup.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `recipe_categories`
--

CREATE TABLE `recipe_categories` (
  `recipe_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe_categories`
--

INSERT INTO `recipe_categories` (`recipe_id`, `category_id`) VALUES
(1, 7),
(1, 8),
(2, 1),
(3, 2),
(4, 4),
(4, 6),
(5, 5),
(6, 5),
(7, 3),
(7, 5),
(8, 8),
(8, 9),
(9, 1),
(9, 9),
(10, 7),
(11, 10),
(12, 1),
(12, 8),
(13, 5),
(19, 8),
(20, 1),
(20, 8),
(21, 6),
(22, 5),
(23, 5),
(24, 2),
(25, 5),
(26, 5),
(27, 1),
(28, 4),
(28, 6),
(29, 2),
(29, 10),
(30, 5),
(31, 2),
(31, 6),
(32, 7),
(33, 2),
(33, 6),
(34, 9),
(35, 3);

-- --------------------------------------------------------

--
-- Table structure for table `recipe_dietary_restrictions`
--

CREATE TABLE `recipe_dietary_restrictions` (
  `recipe_id` int(10) UNSIGNED NOT NULL,
  `dietary_restriction_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe_dietary_restrictions`
--

INSERT INTO `recipe_dietary_restrictions` (`recipe_id`, `dietary_restriction_id`) VALUES
(1, 3),
(1, 5),
(2, 5),
(3, 1),
(3, 5),
(4, 1),
(4, 3),
(5, 5),
(6, 1),
(6, 2),
(6, 3),
(6, 4),
(7, 5),
(8, 1),
(8, 5),
(9, 1),
(9, 2),
(9, 3),
(9, 4),
(9, 5),
(10, 3),
(10, 5),
(11, 1),
(11, 3),
(11, 5),
(12, 3),
(12, 5),
(13, 1),
(13, 5),
(19, 3),
(19, 5),
(20, 3),
(20, 5),
(21, 1),
(21, 2),
(21, 3),
(21, 4),
(21, 5),
(22, 5),
(23, 1),
(23, 2),
(23, 3),
(23, 4),
(24, 5),
(25, 4),
(25, 5),
(26, 5),
(27, 3),
(28, 1),
(28, 3),
(28, 4),
(28, 5),
(29, 1),
(29, 2),
(29, 3),
(29, 4),
(29, 5),
(30, 4),
(30, 5),
(31, 1),
(31, 3),
(31, 5),
(32, 2),
(32, 3),
(32, 4),
(32, 5),
(33, 5),
(34, 1),
(34, 2),
(34, 3),
(34, 4),
(34, 5),
(35, 1),
(35, 2),
(35, 3),
(35, 4),
(35, 5);

-- --------------------------------------------------------

--
-- Table structure for table `recipe_steps`
--

CREATE TABLE `recipe_steps` (
  `step_id` int(10) UNSIGNED NOT NULL,
  `recipe_id` int(10) UNSIGNED NOT NULL,
  `step_number` int(10) UNSIGNED NOT NULL,
  `instruction` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe_steps`
--

INSERT INTO `recipe_steps` (`step_id`, `recipe_id`, `step_number`, `instruction`) VALUES
(1, 1, 1, 'Preheat the oven to 350°F. Grease the bottoms of two loaf pans. Leave the sides ungreased so the batter can rise properly.'),
(2, 1, 2, 'Peel 4 ripe bananas, break into pieces, and place into a bowl. Mash with a fork or potato masher until smooth.'),
(3, 1, 3, 'In a large bowl, beat 1 1/4 cups sugar and 1/2 cup softened butter with a handmixer on medium speed until fluffy and thoroughly mixed. Add 2 eggs and beat until smooth.'),
(4, 1, 4, 'Add the mashed bananas, 1/2 cup buttermilk, and 1 teaspoon vanilla and beat until smooth.'),
(5, 1, 5, 'Using a spatula, gently stir in 2 1/2 cups all-purpose flour, 1 teaspoon baking soda, and 1 teaspoon salt until moistened.'),
(6, 1, 6, 'Gently fold in 1 cup chocolate chips.'),
(7, 1, 7, 'Pour the batter evenly into your loaf pans.'),
(8, 1, 8, 'Bake about 1 hour or until a toothpick inserted in the center comes out clean. Cool 10 minutes in pans on cooling rack.'),
(9, 1, 9, 'Using a dinner knife, gently go around the edges of the pans to loosen the loaves. Once loosened, carefully invert one pan onto your hand and tap to release the loaf. Repeat for other loaf.'),
(10, 1, 10, 'Place loaves on a cooling rack for about 2 hours before slicing.'),
(11, 1, 11, 'Tightly wrap cooled bread and store at room temperature up to 4 days or refrigerate up to a week.'),
(12, 2, 1, 'Melt 1/2 cup unsalted butter in a small saucepan over low heat.'),
(13, 2, 2, 'For the hollandaise, blend 3 egg yolks, 1 tablespoon lemon juice, and 1/4 teaspoon salt. With the blender running on low, slowly drizzle in the warm melted butter until the sauce is smooth and thick. Set aside while you prepare the eggs.'),
(14, 2, 3, 'Split 2 English muffins and toast all 4 halves. Cook 4 slices of Canadian bacon in a skillet over medium heat, then place one slice on each muffin half.'),
(15, 2, 4, 'Bring about 3 inches of water to a gentle simmer in a wide saucepan and add 1 tablespoon white vinegar. Crack each of the 4 large eggs into a small bowl, then gently slide it into the water. Work in batches if the pan is crowded.'),
(16, 2, 5, 'Poach the eggs for about 3 to 4 minutes for set whites and soft yolks, or longer if you prefer firmer yolks. Lift each egg out with a slotted spoon and let it drain briefly.'),
(17, 2, 6, 'Place one poached egg on each muffin half, spoon the hollandaise over the eggs, and serve.'),
(18, 3, 1, 'Preheat the oven to 350°F. Cut a lengthwise slit down one side of each of the 16 dates and remove the pits.'),
(19, 3, 2, 'Divide 4 ounces of goat cheese among the dates and press the sides of each date together around the filling.'),
(20, 3, 3, 'Cut 8 slices of thin-cut bacon in half crosswise. Wrap each stuffed date with one half-slice and secure it with a toothpick.'),
(21, 3, 4, 'Space the wrapped dates evenly on a baking sheet. Bake for 10 minutes.'),
(22, 3, 5, 'Use the toothpicks to turn each date onto one side. Bake for 5 to 8 minutes, then turn the dates onto the other side and bake for another 5 to 8 minutes, until the bacon is browned and crisp.'),
(23, 3, 6, 'Transfer the dates to a plate lined with paper towels. Let them rest for 5 minutes before serving.'),
(24, 4, 1, 'Make the dressing. Add 1/2 cup olive oil, 1/4 cup fresh lime juice, 2 tablespoons honey, 1 teaspoon Dijon mustard, 1 teaspoon salt, and 1/2 teaspoon black pepper to a jar. Seal the jar and shake well.'),
(25, 4, 2, 'Core and dice 1 apple and 1 pear. Add them to a large bowl with 6 cups mixed greens.'),
(26, 4, 3, 'Add 1/3 cup dried cranberries, 1/2 cup crumbled blue cheese, and 1/2 cup salted pecans. Toss gently and serve with the dressing on the side.'),
(27, 5, 1, 'Heat 1 tablespoon olive oil in a large saucepan over low heat.'),
(28, 5, 2, 'Add 2 chopped onions, 2 chopped carrots, 2 chopped celery stalks, 2 chopped garlic cloves, and the chopped leaves from 2 to 3 rosemary sprigs. Cook for 10 minutes, stirring often, until the vegetables soften.'),
(29, 5, 3, 'Raise the heat to medium-high. Add 500 grams ground beef and cook for 3 to 4 minutes, stirring and breaking it up, until browned all over.'),
(30, 5, 4, 'Add two 400-gram cans of plum tomatoes. Finely chop three-quarters of the basil leaves and add them, keeping the rest whole for serving.'),
(31, 5, 5, 'Stir in 1 teaspoon dried oregano, 2 bay leaves, 2 tablespoons tomato purée, 1 beef stock cube, 125 millilitres red wine, and 6 halved cherry tomatoes. Break up the plum tomatoes with a wooden spoon.'),
(32, 5, 6, 'Bring the sauce to a boil, then reduce the heat to a gentle simmer and cover. Simmer for 1 hour and 15 minutes, stirring occasionally, until the sauce is thick.'),
(33, 5, 7, 'As the sauce finishes, cook 400 grams spaghetti according to the package directions.'),
(34, 5, 8, 'Remove the 2 bay leaves from the sauce. Stir in 75 grams grated Parmesan, then taste and adjust the seasoning.'),
(35, 5, 9, 'Drain the spaghetti and toss it with the sauce, or spoon the sauce over each serving. Top with extra grated Parmesan and the reserved basil leaves.'),
(36, 6, 1, 'If the rice isn\'t already cooked, start it according to the package directions. You\'ll need 4 to 5 cups of cooked rice.'),
(37, 6, 2, 'Drain and pat dry 14 ounces of extra-firm tofu. Cut it into cubes about three-quarters of an inch wide and leave them on a clean towel while you make the sauces.'),
(38, 6, 3, 'For the glaze, whisk 3 tablespoons tamari, 3 tablespoons maple syrup, 1 to 2 tablespoons sriracha, and 1 teaspoon minced garlic in a small bowl.'),
(39, 6, 4, 'In a separate bowl, whisk 1/2 cup vegan mayonnaise, 1 to 2 tablespoons sriracha, 2 teaspoons maple syrup, 1 teaspoon rice vinegar, 1 teaspoon tamari, and 1 teaspoon grated ginger. Whisk in 1 tablespoon tomato paste if using.'),
(40, 6, 5, 'Heat 2 tablespoons oil in a large nonstick skillet over medium-high heat. Swirl in 1/4 teaspoon salt and 1/4 teaspoon black pepper. Add the tofu in a single layer and cook undisturbed for 4 to 5 minutes, until golden underneath.'),
(41, 6, 6, 'Flip the tofu and cook for another 4 to 5 minutes. Pour in the glaze, gently turn the tofu to coat, and let it bubble for 1 to 2 minutes before taking the pan off the heat.'),
(42, 6, 7, 'Divide the 4 to 5 cups of cooked rice among 4 bowls. Top with 2 cups cooked shelled edamame, 1 sliced English cucumber, 1 to 2 diced avocados, and the glazed tofu.'),
(43, 6, 8, 'Drizzle the sauce over the bowls. Divide 1/4 cup crispy onions, 1/2 cup cilantro leaves, and 1/2 cup sliced green onions among the bowls. Serve any remaining sauce on the side.'),
(44, 7, 1, 'Melt 1/2 tablespoon butter in a large soup pot over medium-high heat. Add 2 diced celery stalks and 3 to 4 diced carrots. Sauté for 3 minutes, then stir in 1 minced garlic clove and cook for 30 seconds.'),
(45, 7, 2, 'Pour in 10 cups chicken stock or broth. Stir in 1/8 teaspoon each of dried rosemary, dried thyme, and crushed red pepper flakes. Taste the broth before seasoning with up to 1 teaspoon salt and 1/2 teaspoon black pepper.'),
(46, 7, 3, 'Bring the broth to a boil. Add 4 cups dry egg noodles or short pasta, or use 1 batch of uncooked homemade egg noodles. Cook until the noodles are just tender, then take the pot off the heat. The noodles will continue to soften in the hot broth.'),
(47, 7, 4, 'Stir in 3 cups cooked rotisserie chicken. Warm the soup gently if needed, then taste and adjust the seasoning before serving.'),
(48, 8, 1, 'In a saucepan, whisk together 4 cups milk, 1/4 cup unsweetened cocoa powder, and 1/4 cup granulated sugar. Heat over medium-low heat, whisking frequently, until warm. Do not let it boil.'),
(49, 8, 2, 'Add 1/2 cup chocolate chips or chopped chocolate. Whisk continuously until the chocolate has melted and the mixture is smooth.'),
(50, 8, 3, 'Remove the saucepan from the heat. Whisk in 1/4 teaspoon vanilla extract and a pinch of salt if using.'),
(51, 8, 4, 'Divide among 4 mugs. Top with whipped cream or marshmallows as desired and serve.'),
(52, 9, 1, 'Pour 2 cups almond milk into the blender first. Add 1 peeled banana, 1 cup frozen mango, 1 cup frozen pineapple, and 1 cup baby spinach.'),
(53, 9, 2, 'If using, add 1 tablespoon hemp seeds, chia seeds, or plant-based protein powder. Blend until smooth and creamy.'),
(54, 9, 3, 'Divide the smoothie between 2 glasses and serve.'),
(55, 10, 1, 'In a large bowl, whisk together 4 cups flour, 2 to 3 teaspoons kosher salt, and 2 teaspoons instant yeast. Add 2 cups lukewarm water and stir with a spatula until no dry flour remains and the dough is sticky.'),
(56, 10, 2, 'For an optional stretch and fold, cover the bowl and let the dough rest for 30 minutes. Wet your hand, lift one edge of the dough, and fold it toward the centre. Work around the bowl, repeating 8 to 10 times.'),
(57, 10, 3, 'Coat the surface of the dough lightly with olive oil and cover the bowl tightly. Refrigerate overnight, ideally for 18 to 24 hours. If making it the same day, let the dough rise at room temperature until doubled, about 1 1/2 to 2 hours, instead.'),
(58, 10, 4, 'Grease two 8-inch pie plates with butter, or line them with parchment. Pour 1 tablespoon olive oil into each plate.'),
(59, 10, 5, 'Use two forks to pull the dough away from the sides of the bowl and toward the centre. Divide it into two pieces, place one in each pie plate, and turn each piece to coat it in oil.'),
(60, 10, 6, 'Leave the dough uncovered at room temperature until puffy, about 3 to 4 hours for refrigerated dough. If you skipped refrigeration, start checking after 30 to 60 minutes.'),
(61, 10, 7, 'Position a rack in the middle of the oven and preheat to 425°F. If using rosemary, sprinkle 1 to 2 teaspoons over the dough. Drizzle 1 tablespoon olive oil over each round.'),
(62, 10, 8, 'Press your fingertips straight down into the dough to make deep dimples. Gently stretch the dough toward the edges if needed, then sprinkle the surface with flaky sea salt.'),
(63, 10, 9, 'Bake for 25 to 30 minutes, until the underside is golden and crisp. Transfer the focaccia to a wire rack and wait at least 10 minutes before slicing.'),
(64, 10, 10, 'Once cooled, transfer to an airtight bag or container and store at room temperature for up to 3 days or freeze for up to 3 months.'),
(65, 11, 1, 'Measure 1/2 cup finely grated cucumber. Wrap it in a clean kitchen towel and gently squeeze out the excess liquid.'),
(66, 11, 2, 'In a medium bowl, stir together the drained cucumber, 1 cup Greek yogurt, 1 tablespoon lemon juice, 1/2 tablespoon olive oil, 1 grated garlic clove, 1/4 teaspoon sea salt, and 1 tablespoon chopped dill.'),
(67, 11, 3, 'Refrigerate the tzatziki until ready to serve.'),
(68, 12, 1, 'Preheat the oven to 375°F. Line or grease 24 standard muffin cups.'),
(69, 12, 2, 'In a large bowl, whisk together 2 cups pumpkin purée, 1 1/2 cups granulated sugar, 1 cup melted and slightly cooled salted butter, 4 eggs, 2 teaspoons vanilla extract, and 1/2 cup milk until smooth.'),
(70, 12, 3, 'In a separate bowl, whisk together 3 1/2 cups all-purpose flour, 4 teaspoons pumpkin pie spice, 2 teaspoons baking soda, 1 teaspoon baking powder, and 1/4 teaspoon salt. Add 1 teaspoon ground cinnamon if using.'),
(71, 12, 4, 'Add the dry ingredients to the wet ingredients in two additions. Fold gently just until no dry flour remains, then divide the batter among the prepared muffin cups.'),
(72, 12, 5, 'Bake for 18 to 22 minutes, until a toothpick inserted in the centre comes out clean or with a few moist crumbs.'),
(73, 12, 6, 'Let the muffins cool in the pan for 5 minutes, then transfer them to a wire rack to cool completely.'),
(74, 12, 7, 'For the glaze, melt 3 tablespoons salted butter in a small saucepan over medium heat. Swirl the pan as the butter foams. After about 2 to 4 minutes, when the milk solids turn golden brown and smell nutty, remove the pan from the heat and let cool for 5 minutes.'),
(75, 12, 8, 'Whisk 1 cup icing sugar, 3 tablespoons maple syrup, and 1/2 teaspoon vanilla extract into the browned butter. Add 1/4 teaspoon ground cinnamon if using. If the glaze is too thick to drizzle, add 1 to 2 teaspoons milk, a little at a time.'),
(76, 12, 9, 'Drizzle the glaze over the cooled muffins. Let it set for 20 to 30 minutes before serving.'),
(77, 13, 1, 'In a bowl, whisk together 1/4 cup olive oil, the juice and zest of 1 lemon, 4 minced garlic cloves, 2 teaspoons dried oregano, 1 teaspoon paprika, 1 teaspoon salt, and 1/2 teaspoon black pepper.'),
(78, 13, 2, 'Add 1 1/2 pounds boneless, skinless chicken and turn to coat. Cover and refrigerate for 20 to 30 minutes, or marinate overnight.'),
(79, 13, 3, 'Preheat the oven to 425°F. Cut 1 1/2 to 2 pounds of potatoes into bite-sized cubes or wedges. Toss them with 2 tablespoons olive oil, 1 teaspoon dried oregano, 1 teaspoon garlic powder, and salt and pepper to taste.'),
(80, 13, 4, 'Spread the potatoes in a single layer on a large baking sheet. Roast for 25 to 30 minutes, stirring halfway through, until crisp and golden.'),
(81, 13, 5, 'While the potatoes roast, heat a skillet over medium-high heat. Cook the marinated chicken until browned and the thickest part reaches 165°F or 74°C. Allow about 5 to 7 minutes per side for whole pieces; smaller pieces may cook faster.'),
(82, 13, 6, 'Let the chicken rest for a few minutes, then slice any whole pieces into bite-sized portions.'),
(83, 13, 7, 'Divide 4 cups mixed greens among 4 bowls. Add the roasted potatoes and chicken. Top with 1 cup halved cherry tomatoes, 1 diced English cucumber, 1/4 cup sliced red onion, and 1/2 cup Kalamata olives.'),
(84, 13, 8, 'Divide 1/2 cup crumbled feta among the bowls. Finish each bowl with a dollop of tzatziki, and serve with lemon wedges.'),
(92, 19, 1, 'Preheat the oven to 350°F, or 180°C.'),
(93, 19, 2, 'Peel and core 1 kilogram of Granny Smith apples, then cut into roughly 1/2-inch cubes. The apple weight is measured before peeling and coring.'),
(94, 19, 3, 'Place the apples in a bowl. Add 1 tablespoon flour, 1/2 cup white sugar, 1/2 teaspoon cinnamon, and 2 tablespoons lemon juice. Toss until evenly coated.'),
(95, 19, 4, 'Spread the apple mixture evenly in a baking dish with a capacity of approximately 1.5 litres.'),
(96, 19, 5, 'In another bowl, combine 1 cup rolled oats, 1 cup flour, 1 cup loosely packed brown sugar, 1/2 teaspoon baking powder, 1 teaspoon cinnamon, 1/2 cup melted unsalted butter, and a pinch of salt. Mix until moist clumps form.'),
(97, 19, 6, 'Scatter the crumble mixture evenly over the apples, breaking it into smaller clumps with your fingers as needed.'),
(98, 19, 7, 'Bake for 30 to 40 minutes, until the topping is golden brown.'),
(99, 19, 8, 'Remove from the oven, cover loosely with foil, and let rest for 10 minutes so the apple syrup can thicken slightly.'),
(100, 19, 9, 'Serve warm, with vanilla ice cream if desired.'),
(101, 20, 1, 'Preheat your waffle iron according to its manufacturer\'s instructions. Lightly grease it with nonstick cooking spray if recommended for your appliance.'),
(102, 20, 2, 'In a large bowl, whisk together 2 1/4 cups all-purpose flour, 1 tablespoon baking powder, 3 tablespoons sugar, 1/2 teaspoon salt, and 1 teaspoon cinnamon.'),
(103, 20, 3, 'Separate 2 large eggs, placing the whites in a clean medium bowl and the yolks in another bowl.'),
(104, 20, 4, 'Beat the egg whites with a hand mixer until stiff peaks form. Set aside.'),
(105, 20, 5, 'Whisk the egg yolks with 1/2 cup vegetable oil, 2 cups milk, and 1 teaspoon vanilla extract until combined.'),
(106, 20, 6, 'Add the egg yolk mixture to the dry ingredients and stir until combined.'),
(107, 20, 7, 'Gently fold the whipped egg whites into the batter, keeping as much air in the mixture as possible.'),
(108, 20, 8, 'Add the amount of batter recommended for your hot waffle iron. Close and cook according to the manufacturer\'s instructions, until the waffle is golden and cooked through.'),
(109, 20, 9, 'Carefully remove the waffle and repeat with the remaining batter. The number of waffles and total cooking time depend on your waffle iron.'),
(110, 20, 10, 'Serve immediately with butter, syrup, powdered sugar, or your preferred toppings.'),
(111, 21, 1, 'Place 1 pound whole Brussels sprouts in a large bowl of water and soak for 15 minutes.'),
(112, 21, 2, 'Drain and dry the sprouts thoroughly. Remove any damaged outer leaves, trim the ends, and cut each sprout in half.'),
(113, 21, 3, 'Toss the sprouts with 2 1/2 tablespoons olive oil and 3/4 teaspoon sea salt, coating them evenly.'),
(114, 21, 4, 'Choose your cooking method. Preheat the oven to 450°F, or preheat an air fryer to 375°F.'),
(115, 21, 5, 'For the oven method, arrange the sprouts cut side down on a baking sheet. Roast on the middle rack for 20 minutes without flipping. For the air-fryer method, arrange them cut side down in a single layer. Cook for 5 minutes, toss, then cook for another 5 to 6 minutes. Work in batches if needed.'),
(116, 21, 6, 'While the sprouts cook, combine 3 tablespoons maple syrup and 2 tablespoons balsamic vinegar in a small saucepan.'),
(117, 21, 7, 'Simmer the glaze over low-medium heat for about 5 minutes, until it thickens enough to coat the back of a spoon.'),
(118, 21, 8, 'Transfer the brussel sprouts to a serving dish. Drizzle with the glaze immediately before serving and finish with flaky sea salt, if desired.'),
(119, 22, 1, 'Bring a large pot of water to a boil over high heat, seasoning it with no more than 1 tablespoon salt. Fill a large heatproof serving bowl with hot water to warm it, and set aside.'),
(120, 22, 2, 'In a mixing bowl, whisk together 2 large eggs, 2 large egg yolks, 1/3 packed cup grated Pecorino Romano, and 1/3 packed cup grated Parmesan. Add a pinch of salt and a generous amount of black pepper.'),
(121, 22, 3, 'Heat 1 tablespoon olive oil in a large skillet over medium heat. Add 3 1/2 ounces chopped guanciale, pancetta, or bacon. Cook until the fat has rendered and the meat is just beginning to crisp. Remove the skillet from the heat.'),
(122, 22, 4, 'Add 12 ounces spaghetti to the boiling water. Cook until slightly firmer than al dente, checking the package instructions for guidance.'),
(123, 22, 5, 'Shortly before the pasta is ready, gently reheat the pork if needed. Reserve 1 cup pasta cooking water, then drain the spaghetti.'),
(124, 22, 6, 'Add the drained spaghetti to the skillet with the pork. Toss over low heat for about 1 minute.'),
(125, 22, 7, 'Empty and dry the warmed serving bowl. Transfer the hot pasta and pork into it.'),
(126, 22, 8, 'Add the egg and cheese mixture, tossing immediately and thoroughly. Gradually mix in small splashes of reserved pasta water as needed until the sauce is creamy and coats the spaghetti.'),
(127, 22, 9, 'Serve immediately with additional grated Pecorino Romano and black pepper.'),
(128, 23, 1, 'Heat 1 tablespoon coconut oil in a large, deep skillet or pot over medium-high heat. Add 1 tablespoon cumin seeds and 1 tablespoon coriander seeds. Toast for about 45 seconds, until they begin to brown.'),
(129, 23, 2, 'Add 1 chopped head of garlic, about 10 to 12 cloves, and cook for about 2 minutes, until lightly browned.'),
(130, 23, 3, 'Stir in one 28-ounce can crushed tomatoes, 2 tablespoons chopped ginger, 1 tablespoon turmeric, and 2 teaspoons sea salt. Cook for 5 minutes, stirring occasionally.'),
(131, 23, 4, 'Add 1 cup dried brown lentils, 2 cups water, and 1 to 2 teaspoons cayenne powder if desired. Bring to a boil.'),
(132, 23, 5, 'Reduce the heat to low and cover. Simmer for 35 to 40 minutes, or until the lentils are soft, stirring occasionally to prevent sticking. If the mixture becomes too dry, add another 1/2 to 1 cup water as needed.'),
(133, 23, 6, 'Once the lentils are tender and the curry is thick, stir in one 15-ounce can coconut milk and a few handfuls of cherry tomatoes. Return to a simmer.'),
(134, 23, 7, 'Remove from the heat and stir in 1 cup chopped cilantro. Divide into approximately 4 servings and serve.'),
(135, 24, 1, 'Heat 2 tablespoons unsalted butter and 2 tablespoons olive oil in a large skillet over medium-low heat. Add 2 thinly sliced yellow onions. Cook for about 45 minutes, stirring occasionally, until very soft and caramel colored.'),
(136, 24, 2, 'While the onions cook, combine 2 cups shredded mozzarella, 1/2 cup shredded Gruyere, and 1/2 cup chopped chives in a bowl. Set aside.'),
(137, 24, 3, 'Stir 1 teaspoon thyme leaves, 1/2 teaspoon garlic powder, 1/2 teaspoon kosher salt, and 1/2 teaspoon black pepper into the caramelized onions. Cook for another 2 minutes.'),
(138, 24, 4, 'Pour in 1/4 cup low-sodium beef broth and scrape the browned bits from the bottom of the skillet.'),
(139, 24, 5, 'Take the skillet off the heat. Stir in 4 ounces cream cheese and 2 tablespoons Worcestershire sauce. Add half of the cheese and chive mixture and stir until combined.'),
(140, 24, 6, 'Fill the phyllo shells from two 1.9-ounce packages with the onion mixture. Sprinkle the remaining cheese and chive mixture over the tops.'),
(141, 24, 7, 'Choose your cooking method. For an air fryer, set it to 350 degrees Fahrenheit. For a conventional oven, preheat to 350 degrees Fahrenheit and arrange the cups on a baking sheet.'),
(142, 24, 8, 'For the air-fryer method, place the cups in the basket without letting them touch. Cook for 8 to 10 minutes, until the cheese is bubbling and browned and the shells are crisp. Repeat with the remaining cups. For the oven method, bake for about 25 minutes, until golden and crisp.'),
(143, 24, 9, 'Let the cups cool for about 5 minutes before serving warm.'),
(144, 25, 1, 'Have cooked white rice ready for serving. Steam or roast 1 to 2 heads of broccoli, cut into florets, until tender.'),
(145, 25, 2, 'Pat 2 1/4 to 2 1/2 pounds chicken breasts dry and cut into bite-sized cubes. Toss with 1/4 cup cornstarch until evenly coated.'),
(146, 25, 3, 'Heat 1 to 2 tablespoons neutral oil in a large skillet over medium-high heat. Add the chicken in a single layer and cook for about 6 to 8 minutes, turning to brown the pieces. Work in batches if necessary, adding a little more oil as needed.'),
(147, 25, 4, 'While the chicken cooks, whisk together 1 cup soy sauce, 1/2 cup honey, 1 tablespoon Shaoxing wine, 1 tablespoon mirin, 2 teaspoons minced garlic, and 1 teaspoon minced ginger. Add 1 to 2 tablespoons sriracha if desired.'),
(148, 25, 5, 'Return all the chicken to the skillet and reduce the heat to medium. Pour in the sauce, scraping any honey from the mixing bowl into the skillet. Bring to a gentle simmer.'),
(149, 25, 6, 'In a small bowl, stir 1 tablespoon cornstarch with 2 tablespoons water until smooth.'),
(150, 25, 7, 'Stir the cornstarch mixture into the simmering sauce. Cook for another 3 to 5 minutes, stirring, until the sauce thickens and coats the chicken. Confirm the chicken is cooked through before serving.'),
(151, 25, 8, 'Divide the cooked rice among 4 bowls. Top with the honey garlic chicken and broccoli.'),
(152, 25, 9, 'Finish with sliced green onions and sesame seeds, then serve.'),
(153, 26, 1, 'Place 1 pound sweet Italian sausage, 3/4 pound lean ground beef, 1/2 cup minced onion, and 2 crushed garlic cloves in a Dutch oven. Cook over medium heat until the meat is well browned.'),
(154, 26, 2, 'Add one 28-ounce can crushed tomatoes, two 6.5-ounce cans tomato sauce, two 6-ounce cans tomato paste, and 1/2 cup water. Stir to combine.'),
(155, 26, 3, 'Stir in 2 tablespoons white sugar, 2 tablespoons chopped parsley, 1 1/2 teaspoons dried basil, 1 teaspoon salt, 1 teaspoon Italian seasoning, 1/2 teaspoon fennel seeds, and 1/4 teaspoon black pepper. Cover and simmer for about 1 1/2 hours, stirring occasionally.'),
(156, 26, 4, 'Near the end of the simmering time, bring a large pot of lightly salted water to a boil. Add 12 lasagna noodles and cook for 8 to 10 minutes. Drain and rinse with cold water.'),
(157, 26, 5, 'Mix 16 ounces ricotta cheese with 1 large egg, the remaining 2 tablespoons chopped parsley, and the remaining 1/2 teaspoon salt.'),
(158, 26, 6, 'Preheat the oven to 375 degrees Fahrenheit, or 190 degrees Celsius.'),
(159, 26, 7, 'Spread 1 1/2 cups meat sauce across the bottom of a 9-by-13-inch baking dish. Lay 6 noodles lengthwise over the sauce, overlapping them slightly.'),
(160, 26, 8, 'Spread half the ricotta mixture over the noodles. Add one-third of the mozzarella slices, followed by 1 1/2 cups meat sauce and 1/4 cup grated Parmesan.'),
(161, 26, 9, 'Repeat with the remaining 6 noodles, remaining ricotta mixture, another third of the mozzarella, 1 1/2 cups meat sauce, and another 1/4 cup Parmesan. Finish with any remaining sauce, the remaining mozzarella, and the final 1/4 cup Parmesan.'),
(162, 26, 10, 'Cover the dish with foil, keeping it clear of the cheese or lightly greasing its underside to prevent sticking.'),
(163, 26, 11, 'Bake covered for 25 minutes. Remove the foil and bake for another 25 minutes.'),
(164, 26, 12, 'Remove from the oven and let the lasagna rest for 15 minutes before slicing and serving.'),
(165, 27, 1, 'In a jar or container with a lid, combine 1/2 cup rolled oats, 1 tablespoon chia seeds, 1/2 teaspoon maple syrup, and a pinch of sea salt. Add 1/4 cup Greek yogurt if using.'),
(166, 27, 2, 'Pour in 2/3 cup unsweetened almond milk. Stir thoroughly, making sure no clumps of chia seeds remain at the bottom.'),
(167, 27, 3, 'Cover and refrigerate overnight so the oats and chia seeds can absorb the liquid.'),
(168, 27, 4, 'In the morning, stir the oats and add your preferred toppings. Finish with a little extra maple syrup if desired, and serve.'),
(169, 28, 1, 'Preheat the oven to 425°F. Peel and cut enough sweet potatoes into 1/2-inch cubes to measure 6 cups.'),
(170, 28, 2, 'Spread the sweet potatoes on a large sheet pan. Toss with 2 tablespoons olive oil, 1 1/2 teaspoons paprika, 1 1/2 teaspoons garlic powder, 3/4 teaspoon salt, and 1/4 teaspoon black pepper. Leave space between the pieces, using a second pan if necessary.'),
(171, 28, 3, 'Roast for 15 minutes, turn the pieces, and roast for another 10 to 20 minutes, until tender. Set aside to cool.'),
(172, 28, 4, 'Meanwhile, cook 1 cup uncooked quinoa according to its package instructions, using the specified amount of water. Spread the cooked quinoa on a sheet pan to cool. For faster cooling, place the tray in the freezer for about 15 minutes.'),
(173, 28, 5, 'Finely grate 1 teaspoon zest from the lemon, then squeeze out 3 tablespoons lemon juice.'),
(174, 28, 6, 'In a sealable jar, combine the lemon zest and juice with 4 tablespoons red wine vinegar, 1 1/2 tablespoons Dijon mustard, 1/2 teaspoon dried oregano, 1 teaspoon dried basil, 1 tablespoon honey, 1 teaspoon minced garlic, and 1/2 cup olive oil. Add 1/2 teaspoon salt and 1/4 teaspoon pepper, or season to taste.'),
(175, 28, 7, 'Seal the jar and shake until the dressing is well combined. Refrigerate until needed and shake again before using.'),
(176, 28, 8, 'In a large bowl, combine 5 cups chopped baby spinach with the cooled quinoa. Add the cooled sweet potatoes, 1 chopped avocado, 1/3 cup dried cranberries, and 1/4 cup sliced fresh basil if using.'),
(177, 28, 9, 'Dress only the portion you plan to serve immediately. Start with some of the dressing and toss, adding more to taste; about three-quarters of the full dressing is usually enough for the entire salad. Adjust seasoning and serve promptly.'),
(178, 29, 1, 'Preheat the broiler. Position an oven rack about 5 inches below the heating element and line a rimmed baking sheet with aluminum foil.'),
(179, 29, 2, 'Place 4 quartered tomatoes, 2 small onions cut into wedges, 6 peeled garlic cloves, and 3 stemmed serrano peppers on the baking sheet. Use fewer peppers if you prefer a milder salsa.'),
(180, 29, 3, 'Drizzle with 1/4 cup vegetable oil and toss until the vegetables are evenly coated. Spread them across the baking sheet.'),
(181, 29, 4, 'Broil for 10 to 15 minutes, until the vegetables are softened and charred. Watch closely to prevent burning.'),
(182, 29, 5, 'Carefully transfer the roasted vegetables and their juices to a food processor fitted with its chopping blade. Add 2 teaspoons salt and 1 teaspoon ground cumin. Pulse until slightly chunky.'),
(183, 29, 6, 'Add 1/4 cup fresh cilantro and 2 tablespoons lime juice. Pulse briefly until the cilantro is chopped.'),
(184, 29, 7, 'Taste and adjust the salt and lime juice as needed. Transfer to a bowl and serve warm, at room temperature, or slightly chilled.'),
(185, 30, 1, 'Place 1 to 2 cooked salmon fillets, about 4 ounces each, in a microwave-safe bowl. Break the salmon into small flakes with a fork.'),
(186, 30, 2, 'Spread 2 cups cooked rice over the salmon. Nestle 1 ice cube into the center of the rice.'),
(187, 30, 3, 'Cover loosely with microwave-safe parchment paper or a microwave-safe paper plate, allowing steam to escape. Microwave on high for 2 to 2 1/2 minutes, or until heated thoroughly throughout. Carefully remove the bowl and discard any remaining ice.'),
(188, 30, 4, 'Add up to 2 tablespoons soy sauce, 1 to 2 tablespoons Kewpie mayonnaise, and up to 2 teaspoons sriracha if using. Start with smaller amounts, mix with the salmon and rice, and adjust to taste.'),
(189, 30, 5, 'Top with 1/2 diced avocado. Add more sauce or mayonnaise if desired, and sprinkle with sesame seeds if using.'),
(190, 30, 6, 'Divide between 2 servings. Enjoy as bowls, or serve with kimchi and 12 roasted seaweed sheets to scoop up or wrap small portions.'),
(191, 31, 1, 'Place 1 1/2 pounds small white potatoes in a pot. Add enough water to cover them by about 1 inch and season the water with approximately 1 tablespoon kosher salt.'),
(192, 31, 2, 'Bring to a boil over medium-high heat. Cook for about 15 minutes, until the potatoes are easily pierced with a fork.'),
(193, 31, 3, 'Drain the potatoes in a colander and let them cool for about 10 minutes, until comfortable to handle.'),
(194, 31, 4, 'Preheat the oven to 450°F, or 230°C.'),
(195, 31, 5, 'Transfer the potatoes to a bowl. Add 1 1/2 tablespoons olive oil, 1/2 teaspoon garlic powder, 1/2 teaspoon kosher salt, and 1/4 teaspoon black pepper. Toss gently to coat.'),
(196, 31, 6, 'Arrange the potatoes on a baking sheet. Press each one with the bottom of a glass until about 1/2 inch thick, keeping the potatoes separated.'),
(197, 31, 7, 'Roast for 25 to 30 minutes, until golden and becoming crisp.'),
(198, 31, 8, 'Sprinkle 1/4 cup freshly grated Parmesan evenly over the potatoes. Return to the oven for another 5 minutes.'),
(199, 31, 9, 'Serve warm, topped with chopped parsley if desired.'),
(200, 32, 1, 'Before starting, make sure your sourdough starter is bubbly and active. Use 100 grams in a cool kitchen or for faster fermentation, or 50 grams in warmer conditions. Watch the dough\'s rise rather than relying only on the clock.'),
(201, 32, 2, 'In a large bowl, stir together 50 to 100 grams active starter and 375 grams warm water. Add 500 grams bread flour and 9 to 13 grams fine sea salt. Mix until a rough dough forms, using your hands if needed. Cover and rest for 30 minutes.'),
(202, 32, 3, 'Lift one edge of the dough and fold it into the center. Turn the bowl and repeat, making 4 to 5 folds around the dough. Cover and rest for another 30 minutes.'),
(203, 32, 4, 'Repeat the stretch-and-fold process after the rest. If your schedule allows, perform two more sets at 30-minute intervals, for four sets in total.'),
(204, 32, 5, 'Keep the dough covered and let it ferment at room temperature. Approximately 8 to 10 hours at 70°, or 4 to 6 hours in a warmer kitchen around 78°F. Follow the visual signs: the dough should grow by roughly 50 to 75 percent, show a few surface bubbles, and jiggle when the bowl is gently moved. Check its progress during folding as well.'),
(205, 32, 6, 'Turn the dough onto a lightly floured surface. Fold its edges toward the center, working around the dough to form a round. Gently tighten the shape with your hands or a bench scraper.'),
(206, 32, 7, 'Leave the dough seam side up and rest for 30 minutes. Meanwhile, line an 8-inch bowl or proofing basket with a clean towel and dust it with rice flour or bread flour to prevent sticking.'),
(207, 32, 8, 'Gently shape the dough into a round again, then place it seam side up in the prepared bowl or basket. If previous loaves have been dense or gummy, allow an additional 30 to 60 minutes of covered room-temperature proofing before refrigeration.'),
(208, 32, 9, 'Cover the bowl or basket so the dough cannot dry out. Refrigerate for 12 to 18 hours, or up to 48 hours, before baking.'),
(209, 32, 10, 'Place a Dutch oven and its oven-safe lid in the oven. Preheat to 450°F, or 232°C, allowing the pot to heat for at least 45 minutes. Prepare a piece of baking parchment suitable for this temperature.'),
(210, 32, 11, 'Turn the chilled dough onto the parchment so its seam faces down. Score the top with a sharp knife or bread lame; a simple X works well. Carefully lower the dough and parchment into the hot Dutch oven.'),
(211, 32, 12, 'Cover with the hot lid and bake for 30 minutes at 450°F.'),
(212, 32, 13, 'Remove the lid and reduce the oven temperature to 400°F, or 200°C. Bake for another 10 to 15 minutes, until the crust is browned. If the bottom browns too much, finish baking the loaf on an unheated baking sheet instead.'),
(213, 32, 14, 'Transfer the bread to a wire rack and let it cool for at least 1 hour before slicing.'),
(214, 33, 1, 'Steam or saute 10 ounces fresh spinach until wilted. Let it cool, squeeze out the excess water thoroughly, and chop coarsely.'),
(215, 33, 2, 'Preheat the oven to 375°F. Lightly coat a small baking dish or oven-safe skillet with cooking spray. Use a dish suitable for broiling if you plan to brown the top.'),
(216, 33, 3, 'In a bowl, combine 8 ounces softened cream cheese, 1 cup sour cream, the cooked spinach, 1 teaspoon minced garlic, 1/2 teaspoon salt, 1/4 teaspoon pepper, 1/2 cup grated Parmesan, and 3/4 cup shredded mozzarella. Stir until evenly mixed.'),
(217, 33, 4, 'Spread the mixture into the prepared dish. Scatter the remaining 3/4 cup mozzarella over the top.'),
(218, 33, 5, 'Bake for about 20 minutes, until the dip is bubbling and the cheese has melted.'),
(219, 33, 6, 'Switch the oven to broil and cook for another 2 to 3 minutes, watching closely, until the cheese begins to brown.'),
(220, 33, 7, 'Sprinkle with 1 tablespoon chopped parsley and serve warm with bread, crackers, and vegetables.'),
(221, 34, 1, 'Puree 1/2 pound hulled strawberries in a blender or food processor. For a smoother drink, press the puree through a fine-mesh sieve to remove the seeds.'),
(222, 34, 2, 'Combine 1 1/2 cups granulated sugar and 2 cups water in a small saucepan over medium heat.'),
(223, 34, 3, 'Bring to a boil, stirring until the sugar dissolves. Remove from the heat and let the syrup cool to room temperature.'),
(224, 34, 4, 'Strain 1 1/2 cups freshly squeezed lemon juice into a pitcher large enough to hold at least 2 quarts. Stir in the cooled sugar syrup and strawberry puree.'),
(225, 34, 5, 'Refrigerate until cold.'),
(226, 34, 6, 'Before serving, stir in 2 1/2 cups cold water. Taste and add up to another 1/2 cup water if you prefer a less sweet drink.'),
(227, 34, 7, 'Pour into glasses over ice and serve.'),
(228, 35, 1, 'Heat 2 tablespoons olive oil in a large Dutch oven or soup pot over medium-low heat. Add 1 diced onion and 1 teaspoon kosher salt. Cook for 5 minutes, stirring often.'),
(229, 35, 2, 'Add 4 minced garlic cloves, 3 diced carrots, 3 diced celery stalks, and 2 peeled and diced potatoes. Cook for another 5 minutes, stirring often.'),
(230, 35, 3, 'Stir in 2 teaspoons Italian seasoning and cook for 1 minute.'),
(231, 35, 4, 'Add 4 cups vegetable broth, 1 cup water, two 15-ounce cans diced tomatoes with their juices, 1 cup corn, one drained and rinsed 15-ounce can kidney beans, and 1 bay leaf. Add several grinds of black pepper.'),
(232, 35, 5, 'Bring the soup to a boil, then reduce the heat to low. Cover and simmer for about 35 minutes, until the vegetables are tender.'),
(233, 35, 6, 'Remove the pot from the heat and discard the bay leaf. Stir in 1/4 cup chopped fresh parsley and 1 tablespoon lemon juice.'),
(234, 35, 7, 'Taste and add the remaining 1/2 teaspoon kosher salt as needed, adjusting the pepper and lemon juice to your preference. Serve hot.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `dietary_restrictions`
--
ALTER TABLE `dietary_restrictions`
  ADD PRIMARY KEY (`dietary_restriction_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `favourites`
--
ALTER TABLE `favourites`
  ADD PRIMARY KEY (`user_id`,`recipe_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`ingredient_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`recipe_id`),
  ADD KEY `recipes_ibfk_1` (`user_id`);

--
-- Indexes for table `recipe_categories`
--
ALTER TABLE `recipe_categories`
  ADD PRIMARY KEY (`recipe_id`,`category_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `recipe_dietary_restrictions`
--
ALTER TABLE `recipe_dietary_restrictions`
  ADD PRIMARY KEY (`recipe_id`,`dietary_restriction_id`),
  ADD KEY `dietary_restriction_id` (`dietary_restriction_id`);

--
-- Indexes for table `recipe_steps`
--
ALTER TABLE `recipe_steps`
  ADD PRIMARY KEY (`step_id`),
  ADD UNIQUE KEY `recipe_id` (`recipe_id`,`step_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `dietary_restrictions`
--
ALTER TABLE `dietary_restrictions`
  MODIFY `dietary_restriction_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `ingredient_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=356;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `recipe_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `recipe_steps`
--
ALTER TABLE `recipe_steps`
  MODIFY `step_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=235;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favourites`
--
ALTER TABLE `favourites`
  ADD CONSTRAINT `favourites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favourites_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE;

--
-- Constraints for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD CONSTRAINT `ingredients_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE;

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `recipe_categories`
--
ALTER TABLE `recipe_categories`
  ADD CONSTRAINT `recipe_categories_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recipe_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `recipe_dietary_restrictions`
--
ALTER TABLE `recipe_dietary_restrictions`
  ADD CONSTRAINT `recipe_dietary_recipe_fk` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recipe_dietary_restriction_fk` FOREIGN KEY (`dietary_restriction_id`) REFERENCES `dietary_restrictions` (`dietary_restriction_id`);

--
-- Constraints for table `recipe_steps`
--
ALTER TABLE `recipe_steps`
  ADD CONSTRAINT `recipe_steps_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
