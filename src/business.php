<?php
require_once '../../vendor/autoload.php';

use MongoDB\BSON\ObjectID;


function get_db()
{
    $mongo = new MongoDB\Client(
        "mongodb://localhost:27017/wai",
        [
            'username' => 'wai_web',
            'password' => 'w@i_w3b',
        ]);

    $db = $mongo->wai;

    return $db;
}

function addImage($image)
{
    try {
        $db = get_db();
        $db->images->insertOne($image);
        return true;
    } catch (Exception $e) {
        error_log("Error adding image: " . $e->getMessage());
        return false; // Zwraca `false` w przypadku błędu
    }
}
function getGalleryImages($imagesPerPage, $currentPage)
{

    try {
        $db = get_db();

        $totalImages = $db->images->count();
        $totalPages = ceil($totalImages / $imagesPerPage);

        if ($currentPage > $totalPages) {
            $currentPage = 1;
        }

        $skip = ($currentPage - 1) * $imagesPerPage;

        $visibleImages = $db->images->find(
            [],
            [
                'skip' => $skip,
                'limit' => $imagesPerPage,
                'sort' => ['uploaded_at' => -1]
            ]
        )->toArray();

        return [
            'images' => $visibleImages,
            'totalPages' => $totalPages,
        ];
    } catch (Exception $e) {
        error_log("Error fetching gallery images: " . $e->getMessage());
        return [
            'images' => [],
            'totalPages' => 0
        ]; // Zwraca pustą galerię w przypadku błędu
    }
}
function addNewUserDb($password,$email, $login)
{
    try {
        $db = get_db();
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $newUser = [
            'email' => $email,
            'login' => $login,
            'password' => $hashedPassword,
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];
        $db->users->insertOne($newUser);
    } catch (Exception $e) {
        error_log("Error adding new user: " . $e->getMessage());
        throw new Exception("Nie udało się dodać użytkownika do bazy danych.");
    }
}
function findUserByLogin($login)
{
    try {
        $db = get_db();
        return $db->users->findOne(['login' => $login]);
    } catch (Exception $e) {
        error_log("Error finding user by login: " . $e->getMessage());
        return null; // Zwraca `null` w przypadku błędu
    }
}
function findUserByLoginOrEmail($login,$email)
{
    try {
        $db = get_db();
        return $db->users->findOne([
            '$or' => [
                ['email' => $email],
                ['login' => $login]
            ]
        ]);
    } catch (Exception $e) {
        error_log("Error finding user by login or email: " . $e->getMessage());
        return null;
    }
}
?>