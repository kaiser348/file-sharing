<?php
require_once 'config.php';

class Queue {
    private $queuePath;
    
    public function __construct() {
        $this->queuePath = QUEUE_PATH;
    }
    
    public function addJob($type, $data) {
        $jobId = uniqid() . '_' . time();
        $jobFile = $this->queuePath . $jobId . '.job';
        
        $job = [
            'id' => $jobId,
            'type' => $type,
            'data' => $data,
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 'pending'
        ];
        
        file_put_contents($jobFile, json_encode($job));
        return $jobId;
    }
    
    public function processJobs() {
        $jobs = glob($this->queuePath . '*.job');
        
        foreach ($jobs as $jobFile) {
            $job = json_decode(file_get_contents($jobFile), true);
            
            if ($job['status'] !== 'pending') {
                continue;
            }
            
            $this->processJob($job);
            unlink($jobFile);
        }
    }
    
    private function processJob($job) {
        $logMessage = date('Y-m-d H:i:s') . " - Processing job: {$job['type']} - Data: " . json_encode($job['data']) . PHP_EOL;
        file_put_contents(LOG_FILE, $logMessage, FILE_APPEND);
        
        switch ($job['type']) {
            case 'upload':
                $logMessage = date('Y-m-d H:i:s') . " - File uploaded: {$job['data']['filename']} (IP: {$job['data']['ip']})" . PHP_EOL;
                file_put_contents(LOG_FILE, $logMessage, FILE_APPEND);
                break;
            case 'download':
                $logMessage = date('Y-m-d H:i:s') . " - File downloaded: {$job['data']['token']} (IP: {$job['data']['ip']})" . PHP_EOL;
                file_put_contents(LOG_FILE, $logMessage, FILE_APPEND);
                break;
        }
    }
}