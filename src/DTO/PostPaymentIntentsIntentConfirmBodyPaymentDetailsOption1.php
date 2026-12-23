<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyPaymentDetailsOption1 extends DTO
{
    public string $customer_reference;

    public string $order_reference;
}
