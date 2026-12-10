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
    $username = $_POST['username'];
    $password = $_POST['password'];

// 2. Connect to DB (mysqli_connect)

    $conn = mysqli_connect("localhost", "root", "", "user_auth");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

// 3. Prepare a query to select user by username

    $query = "SELECT username, password_hash FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);

// 4. Execute query and get result

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

// 5. If user exists, get the stored password_hash

    $user = mysqli_fetch_assoc($result);
    $stored_hash = $user ? $user['password_hash'] : null;

// 6. Use password_verify() to check if submitted password matches the hash

    $is_match = $stored_hash && password_verify($password, $stored_hash);
   

// 7. If it matches:
// - Set $_SESSION['username'] = $username;
// - Redirect to dashboard.php
    if ($is_match) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit();
        } 

// 8. Else, set $error = "Invalid username or password.";
        else {
                    $error = "Invalid username or password.";
                }

}
?>
<!DOCTYPE html>
<html>
    <head>
    <title>Login</title>
    </head>
    <body>
        <h2>Login</h2>
        <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST" action="">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
        </form>
    </body>
</html> 