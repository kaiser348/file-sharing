<?php
require_once 'Database.php';
require_once 'FileManager.php';
require_once 'Queue.php';
require_once 'RateLimiter.php';

$db = new Database();
$fileManager = new FileManager();
$queue = new Queue();
$rateLimiter = new RateLimiter(1, 600); 

$ip = $_SERVER['REMOTE_ADDR'];


$limitCheck = $rateLimiter->check($ip);

if (!$limitCheck['allowed']) {
    header('Location: index.php?error=' . urlencode($limitCheck['message']));
    exit;
}


if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'Файл превышает максимальный размер (php.ini)',
        UPLOAD_ERR_FORM_SIZE => 'Файл превышает максимальный размер (форма)',
        UPLOAD_ERR_PARTIAL => 'Файл был загружен частично',
        UPLOAD_ERR_NO_FILE => 'Файл не был загружен',
        UPLOAD_ERR_NO_TMP_DIR => 'Отсутствует временная папка',
        UPLOAD_ERR_CANT_WRITE => 'Ошибка записи файла на диск',
        UPLOAD_ERR_EXTENSION => 'Загрузка файла остановлена расширением PHP'
    ];
    $errorMsg = $errors[$_FILES['file']['error']] ?? 'Неизвестная ошибка загрузки';
    header('Location: index.php?error=' . urlencode($errorMsg));
    exit;
}

$file = $_FILES['file'];


if ($file['size'] > 100 * 1024 * 1024) {
    header('Location: index.php?error=' . urlencode('Размер файла не должен превышать 100 МБ'));
    exit;
}

$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz', 'bz2', 'xz'];
$isArchive = in_array($extension, $archiveExtensions);


$code = null;
if ($isArchive && isset($_POST['archive_code']) && !empty(trim($_POST['archive_code']))) {
    $code = trim($_POST['archive_code']);

    if (strlen($code) < 3) {
        header('Location: index.php?error=' . urlencode('Код доступа должен содержать минимум 3 символа'));
        exit;
    }
    
    if (strlen($code) > 50) {
        header('Location: index.php?error=' . urlencode('Код доступа не должен превышать 50 символов'));
        exit;
    }
    
    if (strpos($code, ' ') !== false) {
        header('Location: index.php?error=' . urlencode('Код доступа не должен содержать пробелов'));
        exit;
    }
}


$fileData = $fileManager->saveFile($file, $isArchive, $code);

if (!$fileData) {
    header('Location: index.php?error=' . urlencode('Ошибка при сохранении файла. Проверьте права на папку storage.'));
    exit;
}


if (!$db->insertFile($fileData)) {
    $fileManager->deleteFile($fileData['storage_path']);
    header('Location: index.php?error=' . urlencode('Ошибка при сохранении в базу данных'));
    exit;
}


$queue->addJob('upload', [
    'filename' => $fileData['original_name'],
    'token' => $fileData['token'],
    'ip' => $ip,
    'has_code' => !empty($code)
]);


$rateLimiter->record($ip);

$downloadUrl = $fileManager->getDownloadUrl($fileData['token']);
$redirectUrl = 'index.php?success=1&url=' . urlencode($downloadUrl);
if ($code) {
    $redirectUrl .= '&has_code=1&code=' . urlencode($code);
}
header('Location: ' . $redirectUrl);
exit;