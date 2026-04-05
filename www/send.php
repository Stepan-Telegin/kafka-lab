<?php
error_reporting(E_ALL & ~E_DEPRECATED);
require 'vendor/autoload.php';
require 'QueueManager.php';

$q = new QueueManager();
$q->publish([
    'name' => $_POST['name'] ?? 'Без имени',
    'timestamp' => date('Y-m-d H:i:s')
]);

echo "✅ Сообщение отправлено в Kafka!";
