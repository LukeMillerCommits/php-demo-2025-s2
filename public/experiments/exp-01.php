<?php
/**
 * Experiment 01 - Variables
 *
 * Author:          Luke Miller <https://github.com/LukeMillerCommits>
 * Date created:    2025-08-06
 */

// Variables
// Start with a $
// then _ or a-z
// and then any combination of _, a-z, A-Z, 0-9
// camelCase preferred, but snake_case allowed

$count = 0;
$total_cost = 23.5;
$name = "Jacques d'Carre";


// Arithmetic
// Operators + - * / %

$count = $count + 1;
$count += 1;
$count++;

$count -= 2;
$count *= 6;
$count /= 2;


// String Concatenation
$given_name = "Crystal Chantel";
$family_name = "Leer";
$full_name = $given_name . " " . $family_name;


// String Interpolation
$full_name2 = "{$given_name} {$family_name}"; //recommended
$full_name3 = "$given_name $family_name";

?>

<!-- ! TAB gives the HTML base code -->
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Experiment 01</title>
</head>
<body>
<div class="flex flex-col gap-4">
    <?php
        echo '<h1>Experiment 01</h1>';
        echo "<pre>{$count}</pre>";
        echo "<pre>{$name}</pre>";
        echo "<pre>{$total_cost}</pre>";
        echo "<pre>{$family_name}</pre>";
        echo "<pre>{$given_name}</pre>";
        echo "<pre>{$full_name}</pre>";
        echo "<pre>{$full_name2}</pre>";
        echo "<pre>{$full_name3}</pre>";
    ?>
    <p>Long way to display variable within HTML</p>
    <pre><?php echo $full_name; ?></pre>
    <p>Shortcut display variable within HTML</p>
    <pre><?= $full_name; ?></pre>

</div>

</body>
</html>
