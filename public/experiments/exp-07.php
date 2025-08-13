<?php
/**
 * Experiment 07
 *
 * This is a duplicated version of experiment 06 modified to work with a database
 *
 * Author:          Luke Miller <https://github.com/LukeMillerCommits>
 * Date created:    2025-08-13
 */

require_once __DIR__ . "/../../app/settings.php";

require_once $base_path . "/app/database.php";

$sql = "SELECT * FROM categories;";

$statement = $pdo->query($sql);
$resultCode = $statement->execute();

// var_dump($resultCode);                           this returns true if it executes correctly
// var_dump($statement);                            this returns sql query
// var_dump($statement->rowCount());                this returns row count
// var_dump($statement->fetch());                   this returns first piece of data
// var_dump($statement->fetchAll(PDO::FETCH_OBJ));  this returns all data as objects

$categories = $statement->fetchAll(PDO::FETCH_OBJ);
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0,
    maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Page Title</title>
</head>
<body>
<?php
require_once $base_path . "/resources/templates/header.php";
?>
<h1>
    <?= $_ENV["APP_NAME"]; ?>
</h1>
<main>
    <header>
        <h2> PAGE HEADER</h2>
    </header>
    <article>
        <header>
            <h3>Main body</h3>
        </header>
        <Section>
            <!--            table>(thead>tr>th*3)+(tbody>tr>td*3)+(tfoot>tr>td)-->
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= $category->id ?></td>
                        <td><?= $category->title ?></td>
                        <td><?= $category->description ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="3">
                        Total Rows: count
                    </td>
                </tr>
                </tfoot>
            </table>
        </Section>
    </article>
</main>
<?php
require_once $base_path . "/resources/templates/footer.php";
?>
</body>
</html>
