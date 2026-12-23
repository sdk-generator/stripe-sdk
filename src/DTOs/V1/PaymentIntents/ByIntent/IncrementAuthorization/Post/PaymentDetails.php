<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post;

use \SDKRuntime\Models\DTO;

final class PaymentDetails extends DTO
{
    public string $customer_reference;

    public string $order_reference;
}
