<?php

require_once 'Database.php';
require_once 'FileManager.php';
require_once 'Queue.php';

$token = isset($_GET['token']) ? $_GET['token'] : '';

if (empty($token)) {
    showError('Токен не указан');
    exit;
}

$db = new Database();
$fileManager = new FileManager();
$queue = new Queue();

$file = $db->getFileByToken($token);

if (!$file) {
    showError('Файл не найден');
    exit;
}


if (strtotime($file['expires_at']) < time()) {
    showError('Срок жизни файла истек', 'Файл был удален автоматически через 6 часов после загрузки');
    exit;
}


if ($file['is_archive'] && $file['code_hash'] && !empty($file['code_hash'])) {
  
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
        $enteredCode = trim($_POST['code']);
        
        if (empty($enteredCode)) {
            showError('Необходимо ввести код доступа', 'Пожалуйста, введите код для скачивания архива', $file);
            exit;
        }
        
        if (!password_verify($enteredCode, $file['code_hash'])) {
            showError('Неверный код доступа', 'Проверьте правильность введенного кода и попробуйте снова', $file);
            exit;
        }
    } else {
     
        showCodeForm($file);
        exit;
    }
}


if (!file_exists($file['storage_path'])) {
    showError('Файл не найден в хранилище', 'Возможно, файл был удален');
    exit;
}


$db->incrementDownloadCount($file['id']);


$queue->addJob('download', [
    'token' => $token,
    'ip' => $_SERVER['REMOTE_ADDR']
]);


header('Content-Type: ' . $file['mime_type']);
header('Content-Disposition: attachment; filename="' . $file['original_name'] . '"');
header('Content-Length: ' . $file['size']);
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: public');
readfile($file['storage_path']);
exit;

function showError($title, $message = '', $file = null) {
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ошибка - Файлообменник</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <h1>❌ Ошибка</h1>
            <div class="alert alert-error">
                <strong><?php echo htmlspecialchars($title); ?></strong>
                <?php if ($message): ?>
                    <br><br><?php echo htmlspecialchars($message); ?>
                <?php endif; ?>
            </div>
            <a href="index.php" style="display: inline-block; text-align: center; width: 100%;">
                <button style="background-color: #6c757d;">← Вернуться на главную</button>
            </a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

function showCodeForm($file) {
  
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Введите код доступа - Файлообменник</title>
        <link rel="stylesheet" href="style.css">
        <style>
            .attempts-info {
                background: #fef3c7;
                border-left: 4px solid #f59e0b;
                padding: 0.75rem;
                margin-bottom: 1rem;
                border-radius: 8px;
                font-size: 0.875rem;
            }
        </style>
    </head>
    <body>
        <div class="container download-container">
            <h2>Архив защищен</h2>
            <div class="file-info">
                <p><strong>Файл:</strong> <span class="file-name"><?php echo htmlspecialchars($file['original_name']); ?></span></p>
                <p><strong>Размер:</strong> <?php echo round($file['size'] / 1024 / 1024, 2); ?> МБ</p>
                <p><strong>Скачиваний:</strong> <?php echo $file['download_count']; ?></p>
                <p><strong>Истекает:</strong> <?php echo date('d.m.Y H:i', strtotime($file['expires_at'])); ?></p>
            </div>
            
            <div class="attempts-info">
                Этот архив защищен паролем. Введите код доступа, чтобы скачать файл.
            </div>
            
            <form method="POST" id="codeForm">
                <div class="form-group">
                    <label for="code">Код доступа</label>
                    <input type="password" name="code" id="code" placeholder="Введите код" required autofocus>
                    <div style="margin-top: 0.5rem;">
                        <label style="display: inline-block;">
                            <input type="checkbox" id="showCode" onchange="toggleCodeVisibility()"> Показать код
                        </label>
                    </div>
                </div>
                <button type="submit" id="submitBtn">Проверить и скачать</button>
            </form>
            
            <div class="info-section" style="margin-top: 1.5rem;">
                <a href="index.php" class="text-muted" style="text-decoration: none;">← Вернуться на главную</a>
            </div>
        </div>
        
        <script>
            function toggleCodeVisibility() {
                const codeInput = document.getElementById('code');
                const showCheckbox = document.getElementById('showCode');
                
                if (showCheckbox.checked) {
                    codeInput.type = 'text';
                } else {
                    codeInput.type = 'password';
                }
            }
            
            document.getElementById('codeForm').addEventListener('submit', function(e) {
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.textContent = 'Проверка...';
                submitBtn.disabled = true;
            });
        </script>
    </body>
    </html>
    <?php
    exit;
}
?>