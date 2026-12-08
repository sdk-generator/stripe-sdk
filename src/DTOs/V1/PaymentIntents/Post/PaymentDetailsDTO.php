<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

/**
 * payment_details
 *
 * Provides industry-specific information about the charge.
 */
final class PaymentDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentDetails\CustomerReferenceDTO $customer_reference;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentDetails\OrderReferenceDTO $order_reference;
}
