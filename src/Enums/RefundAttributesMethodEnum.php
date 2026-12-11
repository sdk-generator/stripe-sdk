<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.Sources.Post.Receiver.Refund_attributes_method
 */
enum RefundAttributesMethodEnum: string
{
    case Email = 'email';
    case Manual = 'manual';
    case None = 'none';
}
