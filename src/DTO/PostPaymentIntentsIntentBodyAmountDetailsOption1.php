<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentBodyAmountDetailsOption1 extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    /** @var string|array<array-key, mixed> */
    public string|array $line_items;

    public string|PostPaymentIntentsIntentBodyAmountDetailsOption1ShippingOption1 $shipping;

    public string|PostPaymentIntentsIntentBodyAmountDetailsOption1TaxOption1 $tax;
}
