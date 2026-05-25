<?php

namespace App\Enums;

enum NotificationStatus: string
{
    case PENDING = 'pending';
    case SENT = 'sent';
    case FAILED = 'failed';
    case BLOCKED = 'blocked'; // Bị chặn bởi user settings
}
