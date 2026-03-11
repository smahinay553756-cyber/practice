<?php
require_once 'insert.php';
require_once 'update.php';
require_once 'delete.php';
require_once 'select.php';

$editUser = null;
if (isset($_GET['edit'])) {
    $u_id = intval($_GET['edit']);
    $stmt = $pdo->prepare(
        'SELECT u.*, o.product, o.amount
         FROM users u
         JOIN orders o ON u.user_id = o.user_id
         WHERE u.user_id = ?'
    );
    $stmt->execute([$u_id]);
    $editUser = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Management System</title>
<style>
/* …your existing styles… */
</style>
</head>
<body>
<div class="container">
    <h2>PDO CRUD</h2>
    <h3><?= $editUser ? 'Update Record' : 'Add New User & Order' ?></h3>
    <form method="POST">
        <?php if ($editUser): ?>
            <input type="hidden" name="user_id" value="<?= $editUser['user_id'] ?>">
        <?php endif; ?>
        <input type="text" name="name" placeholder="Full Name"
               value="<?= htmlspecialchars($editUser['name'] ?? '') ?>" required>
        <input type="email" name="email" placeholder="Email"
               value="<?= htmlspecialchars($editUser['email'] ?? '') ?>" required>
        <input type="text" name="product" placeholder="Product"
               value="<?= htmlspecialchars($editUser['product'] ?? '') ?>" required>
        <input type="number" step="0.01" name="amount" placeholder="0.00"
               value="<?= htmlspecialchars($editUser['amount'] ?? '') ?>" required>
        <div style="grid-column: 1 / -1;">
            <button type="submit"
                    name="<?= $editUser ? 'update' : 'add' ?>"
                    class="btn <?= $editUser ? 'btn-update' : 'btn-add' ?>">
                <?= $editUser ? 'Update Record' : 'Add Record' ?>
            </button>
            <?php if ($editUser): ?>
                <a href="landing.php" class="btn" style="background:#95a5a6">Cancel</a>
            <?php endif; ?>
        </div>
    </form>

    <h3>User & Order List</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Product</th>
                <th>Amount</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['user_id'] ?></td>
                <td><strong><?= htmlspecialchars($user['name']) ?></strong></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['product']) ?></td>
                <td>$<?= number_format($user['amount'], 2) ?></td>
                <td>
                    <a href="?edit=<?= $user['user_id'] ?>"
                       class="edit-link">Edit</a>
                    <a href="?delete=<?= $user['user_id'] ?>"
                       class="delete-link"
                       onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>