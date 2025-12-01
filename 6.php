<?php
// Initialize variables
$username = "";
$errors = [];
$uploadedFilePath = "";
$fileInfo = [];

// Run when form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ----------- VALIDATE NAME -----------
    $username = trim($_POST["username"]);
    if (empty($username)) {
        $errors[] = "Name is required.";
    } elseif (strlen($username) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    }

    // ----------- VALIDATE FILE -----------
    if ($_FILES["profile_pic"]["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "File upload error. Error Code: " . $_FILES["profile_pic"]["error"];
    } else {

        $fileName = $_FILES["profile_pic"]["name"];
        $fileTmp  = $_FILES["profile_pic"]["tmp_name"];
        $fileSize = $_FILES["profile_pic"]["size"];
        $fileType = mime_content_type($fileTmp);

        // Allowed file types
        $allowedTypes = ["image/jpeg", "image/jpg", "image/png", "image/gif"];

        // -------- File Type Check --------
        if (!in_array($fileType, $allowedTypes)) {
            $errors[] = "Invalid file type. Only JPG, PNG, GIF allowed.";
        }

        // -------- File Size Check -------- (max 2MB)
        if ($fileSize > 2 * 1024 * 1024) {
            $errors[] = "File size exceeds 2MB limit.";
        }
    }

    // ----------- PROCESS UPLOAD IF NO ERRORS -----------
    if (empty($errors)) {

        // Create uploads folder if not exists
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        // Save file with original name
        $uploadedFilePath = "uploads/" . basename($fileName);
        move_uploaded_file($fileTmp, $uploadedFilePath);

        // Prepare file information for display
        $fileInfo = [
            "name" => $fileName,
            "size" => round($fileSize / (1024 * 1024), 2) . " MB",
            "type" => $fileType,
            "location" => $uploadedFilePath
        ];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile Picture Upload</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .error { color: red; }
        .success { color: green; font-weight: bold; }
        .output-box {
            border: 1px solid #ccc; padding: 15px; margin-top: 20px; width: 400px;
        }
    </style>
</head>
<body>

<h2>Profile Picture Upload</h2>

<form method="POST" action="" enctype="multipart/form-data">

    <label>User Name:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>">

    <br><br>

    <label>Profile Picture:</label>
    <input type="file" name="profile_pic">

    <br><br>

    <button type="submit">Upload</button>

</form>

<hr>

<!-- Display Errors -->
<?php if (!empty($errors)): ?>
    <div class="error">
        <h3>Upload Errors:</h3>
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?php echo $e; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Display Success -->
<?php if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errors)): ?>
    <div class="output-box">
        <p class="success">Profile Picture Uploaded Successfully!</p>

        <p><strong>User Name:</strong> <?php echo htmlspecialchars($username); ?></p>

        <h3>File Information:</h3>
        <p><strong>File Name:</strong> <?php echo $fileInfo["name"]; ?></p>
        <p><strong>File Size:</strong> <?php echo $fileInfo["size"]; ?></p>
        <p><strong>File Type:</strong> <?php echo $fileInfo["type"]; ?></p>
        <p><strong>Saved Location:</strong> <?php echo $fileInfo["location"]; ?></p>

        <br>

        <img src="<?php echo $uploadedFilePath; ?>" width="200px">
    </div>
<?php endif; ?>

</body>
</html>
