<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PaymentDetailsDTO3Variant1;

/**
 * payment_details
 */
final class DTO3Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\PaymentDetailsDTO3Variant1\CustomerReferenceDTO $customer_reference;
    public \StripeSDK\DTOs\PaymentDetailsDTO3Variant1\OrderReferenceDTO $order_reference;
}
