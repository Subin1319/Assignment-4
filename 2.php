<?php
$isSubmitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form</title>
    <style>
        body { font-family: Arial; }
        form { width: 320px; margin-top: 20px; }
        label { display: block; margin-top: 10px; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 5px; }
        .result { margin-top: 25px; padding: 15px; border: 1px solid #ccc; width: 350px; }
    </style>
</head>
<body>

<h2>Feedback Form</h2>

<form method="POST" action="">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Rating (1–5):</label>
    <select name="rating" required>
        <option value="">--Select--</option>
        <?php
            for ($i = 1; $i <= 5; $i++) {
                echo "<option value='$i'>$i</option>";
            }
        ?>
    </select>

    <label>Comment:</label>
    <textarea name="comment" rows="4" required></textarea>

    <br><br>
    <button type="submit">Submit Feedback</button>
</form>

<?php if ($isSubmitted): ?>
<div class="result">
    <h3>Submitted Data</h3>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($_POST['name']); ?></p>
    <p><strong>Rating:</strong> <?php echo htmlspecialchars($_POST['rating']); ?></p>
    <p><strong>Comment:</strong> <?php echo nl2br(htmlspecialchars($_POST['comment'])); ?></p>
</div>
<?php endif; ?>

</body>
</html>
