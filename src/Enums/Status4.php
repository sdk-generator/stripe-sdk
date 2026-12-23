<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status4: string
{
    case Deactivated = 'deactivated';
    case Expired = 'expired';
    case Pending = 'pending';
    case Transactable = 'transactable';
}
