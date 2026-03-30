<?php
require_once 'Database.php';
require_once 'FileManager.php';
require_once 'config.php';

class CleanupWorker {
    private $db;
    private $fileManager;
    
    public function __construct() {
        $this->db = new Database();
        $this->fileManager = new FileManager();
    }
    
    public function run() {
        $expiredFiles = $this->db->getExpiredFiles();
        $deleted = 0;
        
        foreach ($expiredFiles as $file) {
         
            if ($this->fileManager->deleteFile($file['storage_path'])) {
           
                $this->db->deleteFile($file['id']);
                $deleted++;
                
              
                $logMessage = date('Y-m-d H:i:s') . " - Deleted expired file: {$file['original_name']} (ID: {$file['id']}, Token: {$file['token']})" . PHP_EOL;
                file_put_contents(LOG_FILE, $logMessage, FILE_APPEND);
            }
        }
        
        echo date('Y-m-d H:i:s') . " - Cleanup completed. Deleted {$deleted} files.\n";
    }
}


if (php_sapi_name() === 'cli') {
    $worker = new CleanupWorker();
    $worker->run();
} else {
    die('This script can only be run from command line');
}