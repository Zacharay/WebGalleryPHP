<navbar>
    <a href="upload">Upload Image</a>
    <a href="/">Main page</a>
    <a href="/favourites">Favourites</a>
    <?php if (!empty($model['user'])): ?>
        <a href="/logout">Logout</a>
    <?php else: ?>
        <a href="/login">Log in</a>
        <a href="/register">Register</a>
    <?php endif; ?>

</navbar>