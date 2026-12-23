<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\BrandingSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type56;

final class Icon extends DTO
{
    public string $file;

    #[Required]
    public Type56 $type;

    public string $url;
}
