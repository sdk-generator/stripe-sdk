<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Get\Query;

use \SDKRuntime\Models\DTO;

final class Preferences extends DTO
{
    public bool $is_default;

    public bool $is_platform_default;
}
