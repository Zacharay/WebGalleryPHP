<!DOCTYPE html>
<html lang="en">
<?php require_once '../common/head.php'; ?>
<body>
<?php include_once '../common/navbar.php'; ?>


<div class="favorites__container">
    <h1 class="favourite__title">Twoje ulubione obrazy</h1>

    <?php if ( !empty($model['error'])): ?>
        <p><?= htmlspecialchars($model['error']) ?></p>
    <?php else: ?>
        <?php if (isset($model['favourites'])): ?>
            <form method="post" action="/removeFavourites" class="favourite__form">
                <div class="gallery__container">
                    <?php foreach ($model['favourites'] as $image): ?>
                        <div class="image__container">
                            <a href="image?id=<?php echo $image['id']; ?>">
                                <img src="./images/<?php echo $image['miniature']; ?>" alt="Miniature">
                            </a>

                            <div class="gallery__author"><?php echo $image['author'] ?></div>
                            <div class="gallery__title"><?php echo $image['title'] ?></div>

                            <label>
                                <input type="checkbox" name="remove_images[]" value="<?php echo $image['id']; ?>">
                                <span>Usuń</span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="submit" value="Usuń zaznaczone" class="favourite__btn"/>
            </form>
        <?php endif;?>
    <?php endif; ?>
</div>
</body>
</html>