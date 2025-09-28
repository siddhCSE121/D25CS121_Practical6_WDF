<?php
// --- Step 1: Check if form is submitted ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Step 2: Sanitize Inputs ---
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    // --- Step 3: Validate inputs ---
    if (!empty($name) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($password)) {

        // --- Step 4: Store Data in File ---
        $data = "Name: $name | Email: $email | Password: $password\n";
        file_put_contents("registrations.txt", $data, FILE_APPEND);

        // --- Step 5: Show Success Response ---
        echo "<h2>✅ Registration Successful!</h2>";
        echo "<p>Thank you, <b>$name</b>. Your details have been recorded.</p>";
        echo "<a href='register.html'>Go Back</a>";

    } else {
        // --- Step 6: Show Error Response ---
        echo "<h2>❌ Registration Failed!</h2>";
        echo "<p>Invalid input provided. Please try again.</p>";
        echo "<a href='register.html'>Go Back</a>";
    }

} else {
    // If accessed directly without form submit
    echo "<h2>⚠️ Access Denied!</h2>";
}
?>
