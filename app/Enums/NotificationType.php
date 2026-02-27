<?php


namespace App\Enums;

enum NotificationType: string
{
    case Success = 'success';
    case Info = 'info';
    case Warning = 'warning';
    case Danger = 'danger';
}
