<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ReconciliationMode2: string
{
    case Automatic = 'automatic';
    case Manual = 'manual';
    case MerchantDefault = 'merchant_default';
}
