<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Preferences extends DTO
{
    #[Required]
    public bool $is_default;
}
