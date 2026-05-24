<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['user'] = $row['firstname'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link rel="icon" type="image/png" href="../assets/icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <div class="left-panel">

        <img src="../assets/icon.png" class="side-logo">

        <h1>BUCS</h1>

        <p>Messaging System</p>

    </div>

    <div class="right-panel">

        <h2>Login</h2>

        <?php if (isset($error)): ?>
            <p id="message"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">

            <div class="input-group">
                <label>Username</label>

                <input type="text"
                       name="username"
                       placeholder="Enter Username"
                       required>
            </div>

            <div class="input-group">

                <label>Password</label>

                <div class="password-container">

                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="Enter Password"
                           required>

                    <span id="showPassword">👁️</span>

                </div>
            </div>

            <button type="submit" name="login">
                Login
            </button>

        </form>

        <p>
            No account?
            <a href="../index.php">Sign Up</a>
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