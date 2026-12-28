<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\BrandingSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentPagesCheckoutSessionBrandingSettingsIconType;

final class Logo extends DTO
{
    public string $file;

    #[Required]
    public PaymentPagesCheckoutSessionBrandingSettingsIconType $type;

    public string $url;
}
