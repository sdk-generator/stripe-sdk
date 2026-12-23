<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\BrandingSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\BrandingSettings\LogoType;

final class Logo extends DTO
{
    public string $file;

    #[Required]
    public LogoType $type;

    public string $url;
}
