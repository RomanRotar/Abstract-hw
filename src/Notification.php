<?php

interface Notification
{
    public function send($message): string;
    public function getStatus(): string;
    public function getType(): string;
}