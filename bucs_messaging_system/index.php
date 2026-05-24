<?php
include "php/db.php";

$message = "";

if (isset($_POST['signup'])) {

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(firstname, lastname, username, password)
            VALUES('$firstname', '$lastname', '$username', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = "Signup successful!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="icon" type="image/png" href="assets/icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <div class="left-panel">
        <img src="assets/icon.png" class="side-logo">
        <h1>BUCS</h1>
        <p>Messaging System</p>
    </div>

    <div class="right-panel">

        <h2>Sign Up</h2>

        <?php if ($message != ""): ?>
            <p id="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">

            <div class="input-group">
                <label>First Name</label>
                <input type="text" name="firstname" required>
            </div>

            <div class="input-group">
                <label>Last Name</label>
                <input type="text" name="lastname" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <div class="password-container">
        		<input type="password" name="password" id="password" required>

       			 <span id="showPassword">👁️</span>
    		</div>
            </div>

            <button type="submit" name="signup">Sign Up</button>

        </form>

        <p>
            Already have an account?
            <a href="php/login.php">Login</a>
        </p>

    </div>

</div>
<script>
const password = document.getElementById("password");
const showPassword = document.getElementById("showPassword");

showPassword.addEventListener("click", () => {

    if(password.type === "password"){
        password.type = "text";
        showPassword.textContent = "🙈";
    } else {
        password.type = "password";
        showPassword.textContent = "👁️";
    }

});
</script>
</body>
</html>