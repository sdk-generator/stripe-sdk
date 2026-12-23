<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BorderStyle2, FontFamily};

final class PostCheckoutSessionsBodyBrandingSettings extends DTO
{
    public string $background_color;

    public BorderStyle2 $border_style;

    public string $button_color;

    #[Length(max: 5000)]
    public string $display_name;

    public FontFamily $font_family;

    public PostCheckoutSessionsBodyBrandingSettingsIcon $icon;

    public PostCheckoutSessionsBodyBrandingSettingsLogo $logo;
}
