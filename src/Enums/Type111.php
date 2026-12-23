<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type111: string
{
    case Discount = 'discount';
    case Shipping = 'shipping';
    case Sku = 'sku';
    case Tax = 'tax';
}
