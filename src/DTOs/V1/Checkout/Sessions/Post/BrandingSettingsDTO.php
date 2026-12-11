<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

/**
 * branding_settings_params
 *
 * The branding settings for the Checkout Session. This parameter is not allowed if ui_mode is `elements`.
 */
final class BrandingSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'background_color' => [
            'maxLength' => 5000,
        ],
        'button_color' => [
            'maxLength' => 5000,
        ],
        'display_name' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $background_color {
        set {
            $this->assigning('background_color', $value);
            $this->background_color = $value;
        }
    }
    public \StripeSDK\Enums\BorderStyle\SessionsBrandingSettingsEnum $border_style;
    public string|\SDKGenerator\Runtime\Clear $button_color {
        set {
            $this->assigning('button_color', $value);
            $this->button_color = $value;
        }
    }
    public string $display_name {
        set {
            $this->assigning('display_name', $value);
            $this->display_name = $value;
        }
    }
    public \StripeSDK\Enums\FontFamilyEnum $font_family;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\BrandingSettings\SettingsIconDTO $icon;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\BrandingSettings\SettingsLogoDTO $logo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'background_color' => $value === '' ? $this->background_color = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->background_color = $value : parent::assignMember($name, $value)),
            'border_style' => is_string($value) ? $this->border_style = \StripeSDK\Enums\BorderStyle\SessionsBrandingSettingsEnum::from($value) : parent::assignMember($name, $value),
            'button_color' => $value === '' ? $this->button_color = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->button_color = $value : parent::assignMember($name, $value)),
            'display_name' => is_string($value) ? $this->display_name = $value : parent::assignMember($name, $value),
            'font_family' => is_string($value) ? $this->font_family = \StripeSDK\Enums\FontFamilyEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
