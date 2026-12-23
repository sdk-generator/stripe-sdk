<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type56;

final class PostCheckoutSessionsBodyBrandingSettingsIcon extends DTO
{
    public string $file;

    #[Required]
    public Type56 $type;

    public string $url;
}
