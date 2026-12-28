<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\EndBehavior;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Transition extends DTO
{
    #[Required, Length(max: 5000)]
    public string $price;
}
