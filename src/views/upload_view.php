<!DOCTYPE html>
<html lang="en">
<?php require_once '../common/head.php'; ?>
<body>
    <?php include_once '../common/navbar.php'; ?>

    <form action="/upload" method="post" class="upload__form" enctype="multipart/form-data">
        <?php
        if(isset($errors))
        {
            foreach($errors as $e)
            {
                echo "<p class='error__msg'> $e </p>";
            }

        }
        ?>
        <label>
            Zdjecie
            <input type="file" name="image" required/>
        </label>
        <label>
            Znak wodny
            <input type="text" name="watermarkText" required/>
        </label>
        <label>
            Autor
            <input type="text" name="author" required/>
        </label>
        <label>
            Tytuł
            <input type="text" name="title" required/>
        </label>
        <input type="submit" value="Przeslij">
    </form>
</body>
</html>