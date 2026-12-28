<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\Post\ApplicabilityConfig\Scope\Prices;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;
}
