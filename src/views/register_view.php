<!DOCTYPE html>
<html lang="en">
<?php require_once '../common/head.php'; ?>
<body>
<?php include_once '../common/navbar.php'; ?>

<div class="login-form__container">
    <?php if (!empty($_SESSION['user'])): ?>
        <h1>Welcome, <?= htmlspecialchars($_SESSION['user']['login']) ?>!</h1>
        <p>You are already registered and logged in.</p>
        <a href="/logout">Logout</a>
    <?php else: ?>
        <h1>Register</h1>

        <!-- Display Error Message -->
        <?php if (!empty($model['error'])): ?>
            <div class="error__msg">
                <?= $model['error'] ?>
            </div>
        <?php endif; ?>

        <form action="/register" method="post">
            <input type="email" name="email" placeholder="Email">
            <input type="text" name="login" placeholder="Login">
            <input type="password" name="password" placeholder="Password">
            <input type="password" name="password_repeat" placeholder="Repeat Password">
            <input type="submit" value="Register">
        </form>
    <?php endif; ?>
</div>


</body>
</html>