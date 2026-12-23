<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Wire};
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionExposedIdBodyBillingSchedulesItemAppliesToItem extends DTO
{
    #[Length(max: 5000)]
    public string $price;

    #[Wire('type')]
    public const string TYPE = 'price';
}
