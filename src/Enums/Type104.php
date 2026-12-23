<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type104: string
{
    case PaymentIntent = 'payment_intent';
    case PaymentRecord = 'payment_record';
}
