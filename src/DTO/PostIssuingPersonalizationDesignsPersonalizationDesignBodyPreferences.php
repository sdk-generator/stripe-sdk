<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostIssuingPersonalizationDesignsPersonalizationDesignBodyPreferences extends DTO
{
    #[Required]
    public bool $is_default;
}
