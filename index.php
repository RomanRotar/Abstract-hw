<?php
require_once 'src/Notification.php';
require_once 'src/AbstractNotification.php';
require_once 'src/EmailNotification.php';
require_once 'src/SMSNotification.php';


$emailNotification = new EmailNotification();
echo $emailNotification->send('Сообщение для Email') . PHP_EOL;
echo 'Статус: ' . $emailNotification->getStatus() . PHP_EOL;
echo 'Тип: ' . $emailNotification->getType() . PHP_EOL;

$smsNotification = new SMSNotification();
echo $smsNotification->send('Сообщение для SMS') . PHP_EOL;
echo 'Статус: ' . $smsNotification->getStatus() . PHP_EOL;
echo 'Тип: ' . $smsNotification->getType() . PHP_EOL;