<?php

$isSubmitted = ($_SERVER["REQUEST_METHOD"] === "POST");


$client_ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$server_name = $_SERVER['SERVER_NAME'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .info-box, .output-box {
            border: 1px solid #ccc; padding: 15px; width: 450px; margin-top: 20px;
        }
        label { display: block; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Server & Client Information</h2>
<div class="info-box">
    <p><strong>Client IP Address:</strong> <?php echo $client_ip; ?></p>
    <p><strong>Browser & OS:</strong> <?php echo $user_agent; ?></p>
    <p><strong>Server Name:</strong> <?php echo $server_name; ?></p>
</div>

<hr>

<h2>Student Registration Form</h2>

<form method="POST" action="">

    <label>Full Name:</label>
    <input type="text" name="fullname" required>

    <label>Gender:</label>
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other

    <label>Hobbies:</label>
    <input type="checkbox" name="hobbies[]" value="Reading"> Reading
    <input type="checkbox" name="hobbies[]" value="Sports"> Sports
    <input type="checkbox" name="hobbies[]" value="Music"> Music
    <input type="checkbox" name="hobbies[]" value="Traveling"> Traveling

    <label>Country:</label>
    <select name="country" required>
        <option value="">--Select--</option>
        <option value="Nepal">Nepal</option>
        <option value="India">India</option>
        <option value="USA">USA</option>
        <option value="UK">UK</option>
    </select>

    <label>Subjects (Ctrl+Click to select multiple):</label>
    <select name="subjects[]" multiple size="5" required>
        <option value="PHP">PHP</option>
        <option value="Java">Java</option>
        <option value="Database">Database</option>
        <option value="Networking">Networking</option>
        <option value="AI">AI</option>
    </select>

    <br><br>
    <button type="submit">Submit</button>

</form>


<?php if ($isSubmitted): ?>
    <div class="output-box">
        <h3>Student Registration Details</h3>

        <p><strong>Full Name:</strong> 
            <?php echo htmlspecialchars($_POST['fullname']); ?>
        </p>

        <p><strong>Gender:</strong> 
            <?php echo htmlspecialchars($_POST['gender']); ?>
        </p>

        <p><strong>Hobbies:</strong> 
            <?php 
                if (!empty($_POST['hobbies'])) {
                    echo htmlspecialchars(implode(", ", $_POST['hobbies']));
                } else {
                    echo "None";
                }
            ?>
        </p>

        <p><strong>Country:</strong> 
            <?php echo htmlspecialchars($_POST['country']); ?>
        </p>

        <p><strong>Subjects:</strong> 
            <?php 
                if (!empty($_POST['subjects'])) {
                    echo htmlspecialchars(implode(", ", $_POST['subjects']));
                } else {
                    echo "None";
                }
            ?>
        </p>
    </div>
<?php endif; ?>

</body>
</html>
