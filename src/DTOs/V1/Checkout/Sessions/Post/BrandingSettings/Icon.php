<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\BrandingSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\BrandingSettings\IconType;

final class Icon extends DTO
{
    public string $file;

    #[Required]
    public IconType $type;

    public string $url;
}
