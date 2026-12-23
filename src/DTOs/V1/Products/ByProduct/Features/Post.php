<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ByProduct\Features;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Required, Length(max: 5000)]
    public string $entitlement_feature;

    public StringMap $expand;
}
