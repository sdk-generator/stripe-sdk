<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type54;

final class PostCheckoutSessionsBodyBrandingSettingsLogo extends DTO
{
    public string $file;

    #[Required]
    public Type54 $type;

    public string $url;
}
