<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentPagesCheckoutSessionBrandingSettingsIconType;

final class PaymentPagesCheckoutSessionBrandingSettingsLogo extends DTO
{
    #[Length(max: 5000)]
    public string $file;

    #[Required]
    public PaymentPagesCheckoutSessionBrandingSettingsIconType $type;

    #[Length(max: 5000)]
    public string $url;
}
