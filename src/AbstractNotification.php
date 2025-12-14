<?php

abstract class AbstractNotification implements Notification
{
    protected string $status = 'not sent'; 
    protected int $timestamp = 0; 

    public function getStatus(): string
    {
        return $this->status;
    }

    abstract public function send($message): string;

    abstract public function getType(): string;
}