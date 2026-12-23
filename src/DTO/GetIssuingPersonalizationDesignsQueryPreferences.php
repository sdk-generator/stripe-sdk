<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetIssuingPersonalizationDesignsQueryPreferences extends DTO
{
    public bool $is_default;

    public bool $is_platform_default;
}
