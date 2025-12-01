<?php

$size = "";
$toppings = [];
$crust = "";
$errors = [];


if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $size = isset($_POST["size"]) ? $_POST["size"] : "";
    $toppings = isset($_POST["toppings"]) ? $_POST["toppings"] : [];
    $crust = isset($_POST["crust"]) ? $_POST["crust"] : "";


    if ($size === "") {
        $errors[] = "Please select a pizza size.";
    }
    if (empty($toppings)) {
        $errors[] = "Please select at least one topping.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pizza Order</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .error { color: red; }
        .output-box {
            margin-top: 25px; padding: 15px; 
            border: 1px solid #ccc; width: 350px;
        }
    </style>
</head>
<body>

<h2>Pizza Order Form</h2>


<?php if (!empty($errors)): ?>
    <div class="error">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?php echo $e; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <h3>Size:</h3>
    <label>
        <input type="radio" name="size" value="Small"
        <?php if ($size === "Small") echo "checked"; ?>>
        Small
    </label>
    <label>
        <input type="radio" name="size" value="Medium"
        <?php if ($size === "Medium") echo "checked"; ?>>
        Medium
    </label>
    <label>
        <input type="radio" name="size" value="Large"
        <?php if ($size === "Large") echo "checked"; ?>>
        Large
    </label>

    <h3>Toppings:</h3>
    <label>
        <input type="checkbox" name="toppings[]" value="Cheese"
        <?php if (in_array("Cheese", $toppings)) echo "checked"; ?>>
        Cheese
    </label>
    <label>
        <input type="checkbox" name="toppings[]" value="Mushroom"
        <?php if (in_array("Mushroom", $toppings)) echo "checked"; ?>>
        Mushroom
    </label>
    <label>
        <input type="checkbox" name="toppings[]" value="Onion"
        <?php if (in_array("Onion", $toppings)) echo "checked"; ?>>
        Onion
    </label>
    <label>
        <input type="checkbox" name="toppings[]" value="Olive"
        <?php if (in_array("Olive", $toppings)) echo "checked"; ?>>
        Olive
    </label>

    <h3>Crust Type:</h3>
    <select name="crust">
        <option value="Thin" <?php if ($crust === "Thin") echo "selected"; ?>>Thin</option>
        <option value="Regular" <?php if ($crust === "Regular") echo "selected"; ?>>Regular</option>
        <option value="Thick" <?php if ($crust === "Thick") echo "selected"; ?>>Thick</option>
    </select>

    <br><br>
    <button type="submit">Place Order</button>
</form>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errors)): ?>
    <div class="output-box">
        <h3>Your Pizza Order</h3>
        <p><strong>Size:</strong> <?php echo $size; ?></p>
        <p><strong>Toppings:</strong> <?php echo implode(", ", $toppings); ?></p>
        <p><strong>Crust:</strong> <?php echo $crust; ?></p>
    </div>
<?php endif; ?>

</body>
</html>
