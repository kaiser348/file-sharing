<?php
require_once 'config.php';

class FileManager {
    private $storagePath;
    
    public function __construct() {
        $this->storagePath = STORAGE_PATH;
    }
    
    public function saveFile($file, $isArchive = false, $code = null) {
        $token = $this->generateToken();
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $token . ($extension ? '.' . $extension : '');
        $storagePath = $this->storagePath . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $storagePath)) {
            $data = [
                'filename' => $filename,
                'original_name' => $file['name'],
                'mime_type' => $file['type'],
                'size' => $file['size'],
                'storage_path' => $storagePath,
                'token' => $token,
                'created_at' => date('Y-m-d H:i:s'),
                'expires_at' => date('Y-m-d H:i:s', strtotime('+6 hours')),
                'is_archive' => $isArchive ? 1 : 0,
                'code_hash' => null
            ];
            
           
            if ($isArchive && $code && !empty($code)) {
                $data['code_hash'] = password_hash($code, PASSWORD_DEFAULT);
            }
            
            return $data;
        }
        
        return false;
    }
    
    public function getFile($token) {
        $path = $this->storagePath . $token . '*';
        $files = glob($path);
        
        if (!empty($files)) {
            return $files[0];
        }
        
        return false;
    }
    
    public function deleteFile($path) {
        if (file_exists($path)) {
            return unlink($path);
        }
        return false;
    }
    
    private function generateToken() {
        return bin2hex(random_bytes(16));
    }
    
    public function getDownloadUrl($token) {
        return BASE_URL . '/download.php?token=' . $token;
    }
}