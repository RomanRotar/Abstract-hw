<?php
require_once 'AbstractNotification.php';

class EmailNotification extends AbstractNotification
{
    public function send($message): string
    {
        $this->timestamp = time(); 
        $this->status = 'sent';    
        return 'Email отправлен с таким содержимым: ' . $message;
    }

    public function getType(): string
    {
        return 'Email';
    }
}