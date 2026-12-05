<?php
session_start();
// Check if user is already logged in, redirect to dashboard
if(isset($_SESSION['username'])) {
 header("Location: dashboard.php");
 exit();
}

// PHP logic for handling form submission and showing error will go here
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get username and password from $_POST
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // 2. Connect to DB (mysqli_connect)
    $conn = mysqli_connect("localhost", "root", "", "user_auth");

    // 3. Prepare a query to select user by username
    $stmt = mysqli_prepare($conn, "SELECT pass_hash FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);

    // 4. Execute query and get result
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // 5. If user exists, get the stored pass_hash
    if ($row = mysqli_fetch_assoc($result)) {
        // 6. Use password_verify() to check if submitted password matches the hash
        if (password_verify($password, $row['pass_hash'])) {
            // 7. If it matches:
            // Set $_SESSION['username'] = $username;
            session_start();
            $_SESSION['username'] = $username;
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            // Redirect to dashboard.php
            header("Location: dashboard.php");
            exit();
        }
    }

    // 8. Else, set $error = "Invalid username or password.";
    $error = "Invalid username or password.";
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Login</h1>
        <?php if (!empty($error)): ?>
            <p class="error" role="alert"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>