<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Sources\Post;

enum ReceiverRefundAttributesMethod: string
{
    case Email = 'email';
    case Manual = 'manual';
    case None = 'none';
}
