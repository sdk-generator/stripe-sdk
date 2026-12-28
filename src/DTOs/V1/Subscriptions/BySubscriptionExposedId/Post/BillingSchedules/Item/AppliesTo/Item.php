<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\BillingSchedules\Item\AppliesTo;

use \SDKRuntime\Attributes\{Length, Wire};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Length(max: 5000)]
    public string $price;

    #[Wire('type')]
    public const string TYPE = 'price';
}
