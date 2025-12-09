<?php
// Define variables and set to empty values
$nameErr = $emailErr = $genderErr = $dobErr = "";
$name = $email = $gender = $dob = "";
$formSubmitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Flag to track validation success
    $valid = true;

    // --- 1. Name Validation ---
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
        $valid = false;
    } else {
        $name = test_input($_POST["name"]);
        // Check if name contains only letters and whitespace
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
            $valid = false;
        }
    }

    // --- 2. Email Validation ---
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $valid = false;
    } else {
        $email = test_input($_POST["email"]);
        // Check if e-mail address is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
            $valid = false;
        }
    }

    // --- 3. Gender Validation ---
    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
        $valid = false;
    } else {
        $gender = test_input($_POST["gender"]);
    }

    // --- 4. Date of Birth Validation (Simple check for non-empty) ---
    if (empty($_POST["dob"])) {
        $dobErr = "Date of Birth is required";
        $valid = false;
    } else {
        $dob = test_input($_POST["dob"]);
    }
    
    // --- 5. Data Visualization on Success ---
    if ($valid) {
        $formSubmitted = true;
    }
}

/**
 * Helper function to sanitize user input.
 * Strips unnecessary characters (extra space, tab, newline), 
 * removes backslashes, and converts special characters to HTML entities.
 */
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE HTML>  
<html>
<head>
    <title>Bio Data Form</title>
    <style>
        .error { color: #FF0000; }
        .container { margin: 20px; padding: 20px; border: 1px solid #ccc; max-width: 600px; }
        .result-box { background-color: #e6f7ff; border: 1px solid #99d6ff; padding: 15px; margin-top: 20px; }
        h2 { border-bottom: 2px solid #333; padding-bottom: 5px; }
    </style>
</head>
<body>  

<div class="container">
<?php if (!$formSubmitted): ?>
    
    <h2>👤 Bio Data Form</h2>
    <p><span class="error">* required field</span></p>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">  
        Name: <input type="text" name="name" value="<?php echo $name;?>">
        <span class="error">* <?php echo $nameErr;?></span>
        <br><br>
        E-mail: <input type="text" name="email" value="<?php echo $email;?>">
        <span class="error">* <?php echo $emailErr;?></span>
        <br><br>
        Date of Birth: <input type="date" name="dob" value="<?php echo $dob;?>">
        <span class="error">* <?php echo $dobErr;?></span>
        <br><br>
        Gender:
        <input type="radio" name="gender" 
            <?php if (isset($gender) && $gender=="female") echo "checked";?> 
            value="female">Female
        <input type="radio" name="gender" 
            <?php if (isset($gender) && $gender=="male") echo "checked";?> 
            value="male">Male
        <input type="radio" name="gender" 
            <?php if (isset($gender) && $gender=="other") echo "checked";?> 
            value="other">Other  
        <span class="error">* <?php echo $genderErr;?></span>
        <br><br>
        <input type="submit" name="submit" value="Submit Bio Data">  
    </form>
    
<?php else: ?>

    <div class="result-box">
        <h2>✅ Submitted Bio Data Visualization</h2>
        <p>The form data was successfully submitted and validated. Below is the collected information:</p>
        
        <table border="1" style="width:100%; border-collapse: collapse;">
            <tr>
                <td style="font-weight: bold; padding: 8px;">Field</td>
                <td style="font-weight: bold; padding: 8px;">Value</td>
            </tr>
            <tr>
                <td style="padding: 8px;">Name</td>
                <td style="padding: 8px;"><?php echo $name; ?></td>
            </tr>
            <tr>
                <td style="padding: 8px;">Email</td>
                <td style="padding: 8px;"><?php echo $email; ?></td>
            </tr>
            <tr>
                <td style="padding: 8px;">Date of Birth</td>
                <td style="padding: 8px;"><?php echo $dob; ?></td>
            </tr>
            <tr>
                <td style="padding: 8px;">Gender</td>
                <td style="padding: 8px;"><?php echo $gender; ?></td>
            </tr>
        </table>
        
        <p>This data can now be inserted into a database (e.g., MySQL) or processed further.</p>
        <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <input type="submit" value="Go Back to Form">
        </form>
    </div>
    
<?php endif; ?>
</div>

</body>
</html>
