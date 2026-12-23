<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentDetails;

use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public string $customer_reference;

    public string $order_reference;
}
