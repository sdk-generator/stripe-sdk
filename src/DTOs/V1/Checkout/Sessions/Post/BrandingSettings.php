<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\BrandingSettings\{Icon, Logo};
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\{BrandingSettingsBorderStyle, BrandingSettingsFontFamily};

final class BrandingSettings extends DTO
{
    public string $background_color;

    public BrandingSettingsBorderStyle $border_style;

    public string $button_color;

    #[Length(max: 5000)]
    public string $display_name;

    public BrandingSettingsFontFamily $font_family;

    public Icon $icon;

    public Logo $logo;
}
