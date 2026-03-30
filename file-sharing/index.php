<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Файлообменник - Простой обмен файлами без регистрации</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Файлообменник</h1>
        <div class="subtitle">Загружайте и делитесь файлами без регистрации</div>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['success']) && isset($_GET['url'])): ?>
            <div class="alert alert-success">
                <strong>Файл успешно загружен!</strong><br><br>
                🔗 Ссылка для скачивания:<br>
                <a href="<?php echo htmlspecialchars($_GET['url']); ?>" class="word-break"><?php echo htmlspecialchars($_GET['url']); ?></a><br><br>
                Ссылка будет активна в течение 6 часов
                <?php if (isset($_GET['has_code']) && $_GET['has_code'] == '1'): ?>
                    <br><br><strong>Внимание!</strong> Для скачивания архива потребуется код доступа: <strong><?php echo htmlspecialchars($_GET['code'] ?? ''); ?></strong>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form action="upload.php" method="POST" enctype="multipart/form-data" id="uploadForm">
            <div class="form-group">
                <label for="file">Выберите файл</label>
                <input type="file" name="file" id="file" required onchange="checkArchive()">
            </div>
            
        
            <div id="archiveOptions" class="archive-options" style="display: none;">
                <div class="form-group">
                    <label for="archive_code">Код доступа для архива</label>
                    <input type="password" name="archive_code" id="archive_code" placeholder="Введите код для защиты архива">
                    <div style="margin-top: 0.5rem;">
                        <label style="display: inline-block; margin-right: 1rem;">
                            <input type="checkbox" id="showCode" onchange="toggleCodeVisibility()"> Показать код
                        </label>
                        <label style="display: inline-block;">
                            <input type="checkbox" id="randomCode" onchange="generateRandomCode()"> Сгенерировать случайный код
                        </label>
                    </div>
                    <small class="text-muted" style="display: block; margin-top: 0.5rem;">
                        Если установить код, скачивание будет доступно только после его ввода. 
                        Оставьте поле пустым для доступа без кода.
                    </small>
                </div>
            </div>
            
            <button type="submit" id="submitBtn">Загрузить файл</button>
        </form>
        
        <div class="info-section">
            <div class="info-grid">
                <div class="info-card">
                    <strong>100 МБ</strong>
                    Максимальный размер
                </div>
                <div class="info-card">
                    <strong>⏱6 часов</strong>
                    Время хранения
                </div>
                <div class="info-card">
                    <strong>1/IP/час</strong>
                    Лимит загрузок
                </div>
                <div class="info-card">
                    <strong>ZIP, RAR, 7Z</strong>
                    Поддержка архивов
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function checkArchive() {
            const fileInput = document.getElementById('file');
            const archiveOptions = document.getElementById('archiveOptions');
            const fileName = fileInput.value;
            
            if (fileName) {
                const extension = fileName.split('.').pop().toLowerCase();
                const archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz', 'bz2', 'xz'];
                
                if (archiveExtensions.includes(extension)) {
                    archiveOptions.style.display = 'block';
                } else {
                    archiveOptions.style.display = 'none';
                  
                    document.getElementById('archive_code').value = '';
                    document.getElementById('showCode').checked = false;
                    document.getElementById('randomCode').checked = false;
                }
            } else {
                archiveOptions.style.display = 'none';
            }
        }
        
        function toggleCodeVisibility() {
            const codeInput = document.getElementById('archive_code');
            const showCheckbox = document.getElementById('showCode');
            
            if (showCheckbox.checked) {
                codeInput.type = 'text';
            } else {
                codeInput.type = 'password';
            }
        }
        
        function generateRandomCode() {
            const randomCheckbox = document.getElementById('randomCode');
            const codeInput = document.getElementById('archive_code');
            
            if (randomCheckbox.checked) {
             
                const characters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
                let randomCode = '';
                for (let i = 0; i < 8; i++) {
                    randomCode += characters.charAt(Math.floor(Math.random() * characters.length));
                }
                codeInput.value = randomCode;
                
           
                const showCheckbox = document.getElementById('showCode');
                if (!showCheckbox.checked) {
                    showCheckbox.checked = true;
                    codeInput.type = 'text';
                }
            } else {
      
                if (codeInput.value && confirm('Очистить код доступа?')) {
                    codeInput.value = '';
                }
            }
        }
        
        function validateForm() {
            const fileInput = document.getElementById('file');
            const file = fileInput.files[0];
            const submitBtn = document.getElementById('submitBtn');
            const archiveCode = document.getElementById('archive_code').value;
            const fileName = fileInput.value;
            
            if (!file) {
                alert('Пожалуйста, выберите файл');
                return false;
            }
            
            if (file.size > 100 * 1024 * 1024) {
                alert('Размер файла не должен превышать 100 МБ!');
                return false;
            }
            
        
            const extension = fileName.split('.').pop().toLowerCase();
            const archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz', 'bz2', 'xz'];
            const isArchive = archiveExtensions.includes(extension);
            
            if (isArchive && archiveCode) {
         
                if (archiveCode.includes(' ')) {
                    alert('Код доступа не должен содержать пробелов');
                    return false;
                }
                
 
                if (archiveCode.length < 3) {
                    alert('Код доступа должен содержать минимум 3 символа');
                    return false;
                }

                if (archiveCode.length > 50) {
                    alert('Код доступа не должен превышать 50 символов');
                    return false;
                }
            }
            
            submitBtn.textContent = '⏳ Загрузка...';
            submitBtn.disabled = true;
            
            return true;
        }
        

        document.getElementById('uploadForm').addEventListener('submit', validateForm);

        if (document.getElementById('file').value) {
            checkArchive();
        }
    </script>
</body>
</html>