<?php
require_once 'AbstractNotification.php';

class SMSNotification extends AbstractNotification
{
    public function send($message): string
    {
        $this->timestamp = time(); 
        $this->status = 'sent';    
        return 'SMS отправлен с таким содержимым: ' . $message;
    }

    public function getType(): string
    {
        return 'SMS';
    }
}