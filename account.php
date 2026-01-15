<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'classes/Account.php';
include 'classes/Customer.php';

$accounts = array(
    new Account(20020001, "Checking", 5000),
    new Account(20020002, "Savings", 15000),
    new Account(20020003, "Investment", 75000),
    new Account(20020004, "Business", 30000)
);

// Customer info
$customer = new Customer(
    "Chriztia Nicole",
    "Pangilinan",
    "chriztiapangilinan@gmail.com",
    $accounts
);

include 'includes/header.php';
?>

<div style="position:relative; min-height:100vh; background-image:url('./img/bg.jpg'); background-size:cover; background-position:center;">

    <img src="img/logo.png"
         alt="Bank Logo"
         style="position:absolute; top:20px; left:20px; width:120px;">

    <div style="display:flex; flex-direction:column; justify-content:center; align-items:center; padding-top:100px;">

        <h2 style="color:white; text-shadow:1px 1px 3px black;">
            Name: <?php echo $customer->getFullName(); ?>
        </h2>

<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>

    <?php foreach ($customer->accounts as $acc): ?>
        <tr>
            <td><?php echo $acc->number; ?></td>
            <td><?php echo $acc->type; ?></td>
            <td class="<?php echo ($acc->balance >= 0) ? 'credit' : 'overdrawn'; ?>">
                ₱<?php echo number_format($acc->balance, 2); ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

        <br>

        <a href="logout.php" class="logout-button">Logout</a>


    </div>
</div>

<?php include 'includes/footer.php'; ?>
