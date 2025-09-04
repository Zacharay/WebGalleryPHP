<!DOCTYPE html>
<html lang="en">
<?php require_once '../common/head.php'; ?>
<body>
<?php include_once '../common/navbar.php'; ?>

<div class="login-form__container">
    <h1>Login</h1>
    <?php if (!empty($model['error'])): ?>
        <div class="error__msg">
            <?= $model['error'] ?>
        </div>
    <?php endif; ?>
    <form action="/login" method="post">
        <input type="text" name="login" placeholder="Login" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login" required>
    </form>
</div>

</body>
</html>