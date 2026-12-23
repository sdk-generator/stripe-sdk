<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmountType;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsUpiOption1MandateOptions extends DTO
{
    public int $amount;

    public AmountType $amount_type;

    #[Length(max: 20)]
    public string $description;

    public int $end_date;
}
