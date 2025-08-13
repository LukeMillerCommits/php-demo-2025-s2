<?php
/**
 * Experiment 06
 *
 * Author:          Luke Miller <https://github.com/LukeMillerCommits>
 * Date created:    2025-08-13
 */

/*
 * include      insert the contents of the names file
 *              missing files are 'ignored' (warning)
 *              will insert the file multiple times
 *
 * require      insert the contents of the named file
 *              missing files
 *
 *
 */

 require_once __DIR__."/../../app/settings.php";
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Page Title</title>
</head>
<body>
<?php
require_once $base_path."/resources/templates/header.php";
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
            <p>
                Open a new bash terminal (or split the current one
                <kbd>ALT</kbd>+<kbd>SHIFT</kbd>+<kbd>-</kbd>)
            </p>
            <pre><code>
                cd php-demo-2025-s2
                mkdir -p resources/templates
                mkdir -p database/{seeders,migrations}
                touch {resources,resources/templates}/.gitignore
                touch {database,database/{seeders,migrations}}/.gitignore
                touch resources/templates/header.php
                touch resources/templates/footer.php
            </code></pre>
        </Section>
    </article>
</main>
<?php
require_once $base_path."/resources/templates/footer.php";
?>
</body>
</html>
