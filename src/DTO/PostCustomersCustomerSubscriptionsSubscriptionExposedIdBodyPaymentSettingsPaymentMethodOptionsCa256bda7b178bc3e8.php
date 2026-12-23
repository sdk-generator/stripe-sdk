<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmountType;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsCa256bda7b178bc3e8 extends DTO
{
    public int $amount;

    public AmountType $amount_type;

    #[Length(max: 200)]
    public string $description;
}
