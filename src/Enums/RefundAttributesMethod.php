<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RefundAttributesMethod: string
{
    case Email = 'email';
    case Manual = 'manual';
    case None = 'none';
}
