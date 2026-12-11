<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Payment method type.
 *
 * Used by:
 * - dispute_payment_method_details.Type
 */
enum DisputePaymentMethodDetailsEnum: string
{
    case AmazonPay = 'amazon_pay';
    case Card = 'card';
    case Klarna = 'klarna';
    case Paypal = 'paypal';
}
