<?php
require_once "business.php";
function upload(&$model)
{
    $model['user'] = isset($_SESSION['user']) ? $_SESSION['user'] : null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        return upload_handler_controller($model);
    }
    else{
        return 'upload_view';
    }

}
function gallery(&$model)
{
    $imagesPerPage = 3;
    $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1; // Domyślnie strona 1

    $galleryData = getGalleryImages($imagesPerPage, $currentPage);

    $model['images'] = $galleryData['images'];
    $model['currentPage'] = $currentPage;
    $model['totalPages'] = $galleryData['totalPages'];

    $model['favourites'] = isset($_SESSION['favourites']) ? $_SESSION['favourites'] : [];

    $model['user'] = isset($_SESSION['user']) ? $_SESSION['user'] : null;

    return 'gallery_view';

}
function image_controller(&$model)
{
    $uploadDir = __DIR__ . '/web/images/';
    $imageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $model['user'] = isset($_SESSION['user']) ? $_SESSION['user'] : null;
    $watermarkedImage =  "watermark_{$imageId}.jpg";

    if(file_exists($uploadDir.$watermarkedImage ))
    {
        $model['image'] = $watermarkedImage;

        return 'image_view';
    }
    else{
        header("Location: /gallery");
    }


}


function upload_handler_controller(&$model)
{
    $uploadDir = __DIR__ . '/web/images/';
    $errors = [];
    // Ensure the images directory exists.
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $watermarkText = $_POST['watermarkText'];
        $author = $_POST['author'];
        $title = $_POST['title'];



        if ($file['size'] > 1048576) {
            array_push($errors, 'File size exceeds the 1MB limit.');
        }

        $allowedFormats = ['image/jpeg', 'image/png'];
        $fileType = mime_content_type($file['tmp_name']);
        if (!in_array($fileType, $allowedFormats)) {
            array_push($errors, 'Invalid file format. Only JPG and PNG files are allowed.');

        }

        if(!empty($errors))
        {
            $model['errors'] = $errors;
            return 'upload_view';
        }

        $fileID = generateImageId($uploadDir);

        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = "img_{$fileID}.{$fileExtension}";


        $originalPath = $uploadDir . $fileName;
        if (!move_uploaded_file($file['tmp_name'], $originalPath)) {

            $model['errors'] = 'Failed to save the uploaded image.';
            return 'upload_view';
        }
        $image = ['id'=>$fileID,"miniature"=>"miniature_{$fileID}." . $fileExtension,'author'=>$author,'title'=>$title];
        addImage($image);


        $miniaturePath = $uploadDir . "miniature_{$fileID}." . $fileExtension;
        $watermarkedPath = $uploadDir . "watermark_{$fileID}.jpg";


        if (!createMiniature($originalPath, $miniaturePath, 200, 125)) {
            $model['errors'] = 'Failed to create a miniature.';
            return 'upload_view';
        }


        if (!addWatermark($originalPath, $watermarkedPath,$watermarkText)) {
            $model['errors'] = 'Failed to create a watermarked image.';
            return 'upload_view';
        }

        // Success! Update the model.
        $model['success'] = "Images processed successfully!";
        $model['original_image'] = $originalPath;
        $model['miniature_image'] = $miniaturePath;
        $model['watermarked_image'] = $watermarkedPath;

        header("Location: /gallery");
    } else {
        $model['errors'] = 'No file uploaded or an error occurred.';
        return 'upload_view';
    }
}


function generateImageId($uploadDir) {
    $files = scandir($uploadDir);
    $maxId = 0;

    foreach ($files as $file) {

        if ($file === '.' || $file === '..') {
            continue;
        }


        $parts = explode('_', $file);
        if (isset($parts[1])) {
            $idParts = explode('.', $parts[1]);
            if (is_numeric($idParts[0])) {
                $id = (int) $idParts[0];
                if ($id > $maxId) {
                    $maxId = $id;
                }
            }
        }
    }

    return $maxId + 1;
}
function createMiniature($originalPath, $destinationPath, $width, $height)
{
    list($origWidth, $origHeight, $imageType) = getimagesize($originalPath);
    $srcImage = null;

    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $srcImage = imagecreatefromjpeg($originalPath);
            break;
        case IMAGETYPE_PNG:
            $srcImage = imagecreatefrompng($originalPath);
            break;
        default:
            return false;
    }

    $miniImage = imagecreatetruecolor($width, $height);
    imagecopyresampled($miniImage, $srcImage, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);

    $saved = false;
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $saved = imagejpeg($miniImage, $destinationPath, 90);
            break;
        case IMAGETYPE_PNG:
            $saved = imagepng($miniImage, $destinationPath);
            break;
    }

    imagedestroy($srcImage);
    imagedestroy($miniImage);

    return $saved;
}


function addWatermark($originalPath, $destinationPath,$watermarkText)
{
    list($origWidth, $origHeight, $imageType) = getimagesize($originalPath);
    $srcImage = null;

    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $srcImage = imagecreatefromjpeg($originalPath);
            break;
        case IMAGETYPE_PNG:
            $srcImage = imagecreatefrompng($originalPath);
            break;
        default:
            return false;
    }

    $fontSize = 32;
    $watermarkColor = imagecolorallocate($srcImage, 255, 255, 255);

    $textWidth = imagefontwidth($fontSize) * strlen($watermarkText);
    $textHeight = imagefontheight($fontSize);
    $x = 10;
    $y = 10;

    imagestring($srcImage, $fontSize, $x, $y, $watermarkText, $watermarkColor);

    $saved = false;
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $saved = imagejpeg($srcImage, $destinationPath, 90);
            break;
        case IMAGETYPE_PNG:
            $saved = imagepng($srcImage, $destinationPath);
            break;
    }

    imagedestroy($srcImage);

    return $saved;
}

function login(&$model)
{

    if (!empty($_SESSION['user'])) {
        header("Location: /");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = trim($_POST['login']);
        $password = $_POST['password'];

        if (empty($login) || empty($password)) {
            $model['error'] = 'Login and password are required.';
            return 'login_view';
        }


        $user = findUserByLogin($login);
        if (!$user || !password_verify($password, $user['password'])) {
            $model['error'] = 'Invalid login or password.';
            return 'login_view';
        }


        $_SESSION['user'] = [
            'id' => (string)$user['_id'],
            'login' => $user['login'],
            'email' => $user['email'],
        ];
        session_regenerate_id();

        header("Location: /");
        exit;
    }

    return 'login_view';
}
function register(&$model)
{

    if (!empty($_SESSION['user'])) {
        header("Location: /");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email']);
        $login = trim($_POST['login']);
        $password = $_POST['password'];
        $password_repeat = $_POST['password_repeat'];


        if ($password !== $password_repeat) {
            $model['error'] = 'Passwords do not match.';
            return 'register_view';
        }


        $existingUser = findUserByLoginOrEmail($login,$email);

        if ($existingUser) {
            $model['error'] = 'A user with this email or login already exists.';
            return 'register_view';
        }



        addNewUserDb($password,$email, $login);


        $_SESSION['user'] = [
            'email' => $email,
            'login' => $login
        ];
        session_regenerate_id();

        header("Location: /");
        exit;
    }
    else{
        return 'register_view';
    }

}

function logout(&$model)
{
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]);
    session_destroy();

    header("Location: /");
    exit();
}
function saveFavourites(&$model)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_images'])) {
        $selectedImages = $_POST['selected_images'];


        if (!isset($_SESSION['favourites'])) {
            $_SESSION['favourites'] = [];
        }


        $_SESSION['favourites'] = array_unique(array_merge($_SESSION['favourites'], $selectedImages));


        header("Location: /gallery");
        exit;
    } else {
        $model['error'] = "No images selected.";
        $model['user'] = isset($_SESSION['user']) ? $_SESSION['user'] : null;
        return 'gallery_view';
    }
}
function favourites(&$model)
{
    $model['user'] = isset($_SESSION['user']) ? $_SESSION['user'] : null;
    $favourites = isset($_SESSION['favourites']) ? $_SESSION['favourites'] : [];

    if (empty($favourites)) {
        $model['error'] = "Nie masz zapisanych ulubionych obrazów.";
        return 'favourites_view';
    }
    $favourites = array_map('intval',$favourites);


    if (!empty($favourites)) {
        $db = get_db();
        $favouritesData = $db->images->find(
            ['id' => ['$in' => $favourites]]
        )->toArray();

        $model['favourites'] = $favouritesData;
    } else {
        $model['error'] = "Nie masz zapisanych ulubionych obrazów.";
    }

    $model['favourites'] = $favouritesData;



    return 'favourites_view';
}

function removeFavourites(&$model) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_images'])) {
        $imagesToRemove = $_POST['remove_images']; // Pobierz ID obrazów do usunięcia


        if (isset($_SESSION['favourites'])) {
            $_SESSION['favourites'] = array_diff($_SESSION['favourites'], $imagesToRemove);
        }

        header("Location: /favourites");
        exit;
    } else {
        $model['error'] = "Nie wybrano obrazów do usunięcia.";
        return 'favourites_view';
    }
}

?>