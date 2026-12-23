<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostEntitlementsFeaturesIdBody extends DTO
{
    public bool $active;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 80)]
    public string $name;
}
