<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post;

/**
 * payment_details_order_customer_reference_param
 *
 * Provides industry-specific information about the charge.
 */
final class PaymentDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\PaymentDetails\CustomerReferenceDTO $customer_reference;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\PaymentDetails\OrderReferenceDTO $order_reference;
}
