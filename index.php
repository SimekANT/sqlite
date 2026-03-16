<?php
session_start();
require "init.php";

# Přidání zájmu
if (isset($_POST["add"])) {

    $name = trim($_POST["name"]);

    if ($name === "") {
        $_SESSION["msg"] = "Pole nesmí být prázdné.";
    } else {

        try {
            $stmt = $db->prepare("INSERT INTO interests (name) VALUES (?)");
            $stmt->execute([$name]);

            $_SESSION["msg"] = "Zájem byl přidán.";

        } catch (PDOException $e) {
            $_SESSION["msg"] = "Tento zájem už existuje.";
        }
    }

    header("Location: index.php");
    exit;
}

# Mazání
if (isset($_POST["delete_id"])) {

    $stmt = $db->prepare("DELETE FROM interests WHERE id = ?");
    $stmt->execute([$_POST["delete_id"]]);

    $_SESSION["msg"] = "Zájem byl odstraněn.";

    header("Location: index.php");
    exit;
}

# Aktualizace
if (isset($_POST["update"])) {

    $name = trim($_POST["name"]);
    $id = $_POST["id"];

    if ($name === "") {
        $_SESSION["msg"] = "Pole nesmí být prázdné.";
    } else {

        try {
            $stmt = $db->prepare("
                UPDATE interests
                SET name = ?
                WHERE id = ?
            ");

            $stmt->execute([$name, $id]);

            $_SESSION["msg"] = "Zájem byl upraven.";

        } catch (PDOException $e) {
            $_SESSION["msg"] = "Tento zájem už existuje.";
        }
    }

    header("Location: index.php");
    exit;
}

# Načtení zájmů
$stmt = $db->query("SELECT * FROM interests");
$interests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>IT Profil</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Moje zájmy</h1>

<?php
if (isset($_SESSION["msg"])) {
    echo "<p>" . $_SESSION["msg"] . "</p>";
    unset($_SESSION["msg"]);
}
?>

<h2>Seznam zájmů</h2>

<ul>
<?php foreach ($interests as $interest): ?>
<li>

<?php
if (isset($_GET["edit"]) && $_GET["edit"] == $interest["id"]):
?>

<form method="post">
<input type="hidden" name="id" value="<?= $interest["id"] ?>">
<input type="text" name="name" value="<?= htmlspecialchars($interest["name"]) ?>">
<button type="submit" name="update">Uložit</button>
</form>

<?php else: ?>

<?= htmlspecialchars($interest["name"]) ?>

<a href="?edit=<?= $interest["id"] ?>">Upravit</a>

<form method="post" style="display:inline;">
<input type="hidden" name="delete_id" value="<?= $interest["id"] ?>">
<button type="submit">Smazat</button>
</form>

<?php endif; ?>

</li>
<?php endforeach; ?>
</ul>

<h2>Přidat nový zájem</h2>

<form method="post">
<input type="text" name="name">
<button type="submit" name="add">Přidat</button>
</form>

</body>
</html>