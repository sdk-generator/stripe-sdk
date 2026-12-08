<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PaymentDetailsDTO2Variant1;

/**
 * payment_details_capture_params
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\PaymentDetailsDTO2Variant1\CustomerReferenceDTO $customer_reference;
    public \StripeSDK\DTOs\PaymentDetailsDTO2Variant1\OrderReferenceDTO $order_reference;
}
