<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PaymentDetailsDTOVariant1;

/**
 * payment_details
 */
final class DetailsDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\PaymentDetailsDTOVariant1\CustomerReferenceDTO $customer_reference;
    public \StripeSDK\DTOs\PaymentDetailsDTOVariant1\OrderReferenceDTO $order_reference;
}
