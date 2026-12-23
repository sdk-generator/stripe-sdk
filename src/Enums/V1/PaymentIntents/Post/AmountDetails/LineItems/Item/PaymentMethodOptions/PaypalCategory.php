<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\Post\AmountDetails\LineItems\Item\PaymentMethodOptions;

enum PaypalCategory: string
{
    case DigitalGoods = 'digital_goods';
    case Donation = 'donation';
    case PhysicalGoods = 'physical_goods';
}
