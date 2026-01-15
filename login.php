<?php
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['username'] == "Tia" && $_POST['password'] == "1219") {
        $_SESSION['logged_in'] = true;
        header("Location: account.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}

include 'includes/header.php';
?>

<div style="
    position: relative;
    min-height: 100vh;
    background-image: url('img/bg.jpg');
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
">

    <img src="img/logo.png" 
         alt="Bank Logo" 
         style="position: absolute; top: 20px; left: 20px; width: 120px;">

    <div style="
        background-color: rgba(116, 116, 116, 0.95);
        padding: 50px 60px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        text-align: center;
        color: white;
        min-width: 350px;
        max-width: 400px;
    ">

        <h2 style="
            margin-bottom: 30px; 
            font-size: 28px; 
            text-shadow: 1px 1px 3px black;
        ">Login</h2>

        <form method="post">
            <div style="margin-bottom: 15px; text-align:left;">
                <label for="username" style="font-weight:bold;">Username</label>
                <input type="text" name="username" id="username" placeholder="Enter username" style="
                    width: 100%;
                    padding: 10px;
                    margin-top: 5px;
                    border-radius: 6px;
                    border: none;
                ">
            </div>

            <div style="margin-bottom: 20px; text-align:left;">
                <label for="password" style="font-weight:bold;">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter password" style="
                    width: 100%;
                    padding: 10px;
                    margin-top: 5px;
                    border-radius: 6px;
                    border: none;
                ">
            </div>

            <button type="submit" style="
                width: 100%;
                padding: 12px;
                border: none;
                border-radius: 6px;
                background-color: #2563eb;
                color: white;
                font-weight: bold;
                font-size: 16px;
                cursor: pointer;
                transition: background-color 0.3s;
            "
            onmouseover="this.style.backgroundColor='#1e40af';"
            onmouseout="this.style.backgroundColor='#2563eb';"
            >
                Login
            </button>
        </form>

        <?php if (!empty($error)) : ?>
            <p style="
                color: red;
                margin-top: 15px;
                text-shadow: 1px 1px 1px black;
                font-weight: bold;
            ">
                <?php echo $error; ?>
            </p>
        <?php endif; ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
