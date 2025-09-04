<!DOCTYPE html>
<html lang="en">
<?php require_once '../common/head.php'; ?>
<body>
<?php include_once '../common/navbar.php'; ?>
<form method="post" action="/saveFavourites" class="favourite__form">
<div class="gallery__container">
    <?php if (isset($model['images']) && is_array($model['images'])): ?>
        <?php foreach ($model['images'] as $image): ?>
            <div class="image__container">
                <a href="image?id=<?php echo $image['id']; ?>">
                    <img src="./images/<?php echo $image['miniature']; ?>" alt="Miniature">
                </a>

                <div class="gallery__author"><?php echo $image['author']?></div>
                <div class="gallery__title"><?php echo $image['title']?></div>
                <label>
                    <input type="checkbox" name="selected_images[]" value="<?php echo $image['id']; ?>"
                        <?php echo in_array($image['id'], $model['favourites']) ? 'checked' : ''; ?>>
                    <span>Wybierz</span>
                </label>
            </div>

        <?php endforeach; ?>

    <?php else: ?>
        <p>No images found.</p>
    <?php endif; ?>
</div>
    <input type="submit" value="Zapisz" class="favourite__btn"/>
</form>
<div class="pagination__container">
    <?php
        for ($i = 1; $i <= $model['totalPages']; $i++) {
           echo  '<a href=/gallery?page='.$i.'>'.$i.'</a>';
        }
    ?>

</div>
</body>
</html>