<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentPagesCheckoutSessionBrandingSettingsBorderStyle;

final class PaymentPagesCheckoutSessionBrandingSettings extends DTO
{
    #[Required, Length(max: 5000)]
    public string $background_color;

    #[Required]
    public PaymentPagesCheckoutSessionBrandingSettingsBorderStyle $border_style;

    #[Required, Length(max: 5000)]
    public string $button_color;

    #[Required, Length(max: 5000)]
    public string $display_name;

    #[Required, Length(max: 5000)]
    public string $font_family;

    public ?PaymentPagesCheckoutSessionBrandingSettingsIcon $icon;

    public ?PaymentPagesCheckoutSessionBrandingSettingsLogo $logo;
}
