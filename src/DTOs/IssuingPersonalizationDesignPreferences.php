<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IssuingPersonalizationDesignPreferences extends DTO
{
    #[Required]
    public bool $is_default;

    public ?bool $is_platform_default;
}
