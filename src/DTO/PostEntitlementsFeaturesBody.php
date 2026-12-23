<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostEntitlementsFeaturesBody extends DTO
{
    public StringMap $expand;

    #[Required, Length(max: 80)]
    public string $lookup_key;

    public StringMap $metadata;

    #[Required, Length(max: 80)]
    public string $name;
}
