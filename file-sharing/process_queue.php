<?php
require_once 'Queue.php';


if (php_sapi_name() === 'cli') {
    $queue = new Queue();
    $queue->processJobs();
    echo date('Y-m-d H:i:s') . " - Queue processed\n";
} else {
    die('This script can only be run from command line');
}