<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentFlowsPaymentDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $customer_reference;

    #[Length(max: 5000), NullableField]
    public ?string $order_reference;
}
