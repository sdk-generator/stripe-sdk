<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Upi\Option1;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Upi\Option1\MandateOptionsAmountType;

final class MandateOptions extends DTO
{
    public int $amount;

    public MandateOptionsAmountType $amount_type;

    #[Length(max: 20)]
    public string $description;

    public int $end_date;
}
