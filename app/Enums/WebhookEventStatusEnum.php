<?php

namespace App\Enums;

enum WebhookEventStatusEnum: string
{
    case SUCCESS = 'success';
    case PENDING = 'pending';
    case FAILED = 'failed';
}
