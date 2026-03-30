<?php
class RateLimiter {
    private $storagePath;
    private $limit;
    private $timeWindow;
    
    public function __construct($limit = 1, $timeWindow = 3600) {
        $this->storagePath = __DIR__ . '/ratelimit/';
        $this->limit = $limit;
        $this->timeWindow = $timeWindow;
        
    
        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0777, true);
        }
    }
    
 
    public function check($ip) {
        $file = $this->storagePath . md5($ip) . '.json';
        $now = time();
        
  
        if (!file_exists($file)) {
            return [
                'allowed' => true,
                'message' => 'Можно загрузить файл',
                'remaining' => $this->limit,
                'reset_in' => 0
            ];
        }
        
        $data = json_decode(file_get_contents($file), true);
        
        if (!isset($data['requests']) || !is_array($data['requests'])) {
            return [
                'allowed' => true,
                'message' => 'Можно загрузить файл',
                'remaining' => $this->limit,
                'reset_in' => 0
            ];
        }
        
   
        $activeRequests = array_filter($data['requests'], function($timestamp) use ($now) {
            return ($now - $timestamp) < $this->timeWindow;
        });
        
        $count = count($activeRequests);
        

        if ($count >= $this->limit) {

            $oldest = min($activeRequests);
            $resetTime = $oldest + $this->timeWindow;
            $resetIn = max(0, $resetTime - $now);
            $hoursLeft = floor($resetIn / 3600);
            $minutesLeft = ceil(($resetIn % 3600) / 60);
            
            $timeLeft = '';
            if ($hoursLeft > 0) {
                $timeLeft = $hoursLeft . ' час(а/ов) ' . $minutesLeft . ' минут';
            } else {
                $timeLeft = $minutesLeft . ' минут';
            }
            
            return [
                'allowed' => false,
                'message' => "Превышен лимит загрузок. Вы можете загрузить только {$this->limit} файл каждые 10 минут. Попробуйте через {$timeLeft}.",
                'remaining' => 0,
                'reset_in' => $resetIn,
                'hours_left' => $hoursLeft,
                'minutes_left' => $minutesLeft
            ];
        }
        

        $remaining = $this->limit - $count;
        return [
            'allowed' => true,
            'message' => "Можно загрузить файл. Осталось {$remaining} из {$this->limit} загрузок в час",
            'remaining' => $remaining,
            'reset_in' => 0
        ];
    }
    
    
    public function record($ip) {
        $file = $this->storagePath . md5($ip) . '.json';
        $now = time();
        
        $data = [];
        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            if (!isset($data['requests']) || !is_array($data['requests'])) {
                $data['requests'] = [];
            }
        } else {
            $data['requests'] = [];
        }
        

        $data['requests'] = array_filter($data['requests'], function($timestamp) use ($now) {
            return ($now - $timestamp) < $this->timeWindow;
        });
        
 
        $data['requests'][] = $now;
        
     
        file_put_contents($file, json_encode($data));
        
        return true;
    }
    
    
    public function reset($ip) {
        $file = $this->storagePath . md5($ip) . '.json';
        if (file_exists($file)) {
            unlink($file);
            return true;
        }
        return false;
    }
    
  
    public function getInfo($ip) {
        $file = $this->storagePath . md5($ip) . '.json';
        $now = time();
        
        if (!file_exists($file)) {
            return [
                'limit' => $this->limit,
                'current' => 0,
                'remaining' => $this->limit,
                'can_upload' => true,
                'time_window' => $this->timeWindow,
                'reset_in' => 0
            ];
        }
        
        $data = json_decode(file_get_contents($file), true);
        
        if (!isset($data['requests']) || !is_array($data['requests'])) {
            return [
                'limit' => $this->limit,
                'current' => 0,
                'remaining' => $this->limit,
                'can_upload' => true,
                'time_window' => $this->timeWindow,
                'reset_in' => 0
            ];
        }
        

        $activeRequests = array_filter($data['requests'], function($timestamp) use ($now) {
            return ($now - $timestamp) < $this->timeWindow;
        });
        
        $count = count($activeRequests);
        $remaining = max(0, $this->limit - $count);
        
        $resetIn = 0;
        if ($count >= $this->limit && !empty($activeRequests)) {
            $oldest = min($activeRequests);
            $resetIn = max(0, ($oldest + $this->timeWindow) - $now);
        }
        
        return [
            'limit' => $this->limit,
            'current' => $count,
            'remaining' => $remaining,
            'can_upload' => $count < $this->limit,
            'time_window' => $this->timeWindow,
            'reset_in' => $resetIn,
            'reset_in_minutes' => ceil($resetIn / 60),
            'ip' => $ip
        ];
    }
    

    public function cleanup() {
        $files = glob($this->storagePath . '*.json');
        $now = time();
        $deleted = 0;
        
        foreach ($files as $file) {
            $data = json_decode(file_get_contents($file), true);
            if (isset($data['requests']) && is_array($data['requests'])) {

                $data['requests'] = array_filter($data['requests'], function($timestamp) use ($now) {
                    return ($now - $timestamp) < $this->timeWindow;
                });
                
                if (empty($data['requests'])) {
              
                    unlink($file);
                    $deleted++;
                } else {
    
                    file_put_contents($file, json_encode($data));
                }
            }
        }
        
        return $deleted;
    }
}