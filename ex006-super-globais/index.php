<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <main>
        <pre>
            <?php
            setcookie("nome", "lorran", time() + 3000);
            session_start();
            $_SESSION["teste"] = "Ola mundo";

            echo '<br>Super global $_COOKIE<br>';
            var_dump($_COOKIE);

            echo '<br>Super global $_SESSION<br>';
            var_dump($_SESSION);

            echo '<br>Super global $_ENV<br>';
            var_dump($_ENV);
            
            echo '<br>Super global $_SERVER<br>';
            var_dump($_SERVER);
            ?>
        </pre>
    </main>
</body>

</html>