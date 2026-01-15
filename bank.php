<?php 
include 'classes/Account.php';
include 'classes/Customer.php';

$accounts = [
    new Account(20489446, 'Checking', -20),
    new Account(20148896, 'Savings', 380),
    new Account(20624578, 'Investment', 500),
    new Account(20391110, 'Withdrawal', -100)
];

$customer = new Customer('Bianca', 'Zepeda', 'bczepeda@gmail.com', '12345678', $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neo Bank</title>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <h1>NAME: <?= strtoupper($customer->getFullName()) ?></h1>
    <table>
        <thead>
            <tr>
                <th>ACCOUNT NUMBER</th>
                <th>ACCOUNT TYPE</th>
                <th>BALANCE</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customer->accounts as $account): ?>
            <tr>
                <td><?= $account->number ?></td>
                <td><?= $account->type ?></td>
                <?php if($account->balance >= 0): ?>
                <td class="credit">₱<?= number_format($account->balance, 0) ?></td>
                <?php else: ?>
                <td class="overdrawn">₱<?= number_format($account->balance, 0) ?></td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php include 'includes/footer.php'; ?>
</body>
</html>