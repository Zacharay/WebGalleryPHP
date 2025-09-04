<!DOCTYPE html>
<html lang="en">
<?php require_once '../common/head.php'; ?>
<body>
<?php include_once '../common/navbar.php'; ?>
<div class="original__image">
    <?php if(isset($model))
    {
        if($model['image'])
        {
            echo '<img src=./images/'.$model['image'].' alt="Image">';
        }
    }?>

</div>
</body>
</html>