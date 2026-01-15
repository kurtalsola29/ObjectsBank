<?php
include 'classes/Account.php';
include 'classes/Customer.php';
include 'includes/header.php';

$accounts = [
    new Account('1001', 'Savings', 25000),
    new Account('1002', 'Checking', -1500),
    new Account('1003', 'Time Deposit', 50000),
    new Account('1004', 'Earnings', 0)
];

$customer = new Customer('Juan', 'Dela Cruz', $accounts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank</title>
</head>
<body>
<h2>NAME: <?= $customer->getFullName(); ?></h2>
<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>

    <?php foreach ($customer->getAccounts() as $account): ?>
        <tr>
            <td><?= $account->getAccNum(); ?></td>
            <td><?= $account->getAccType(); ?></td>

            <?php if ($account->getBalance() >= 0):?>
                <td class="credit">
                    P<?= number_format($account->getBalance(), 2); ?>
                </td>
            <?php else: ?>
                <td class="overdrawn">
                    P<?= number_format($account->getBalance(), 2); ?>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</body>
</html>