<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post;

/**
 * carrier_text_param
 *
 * Hash containing carrier text, for use with physical bundles that support carrier text.
 */
final class CarrierTextDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'footer_body' => [
            'maxLength' => 200,
        ],
        'footer_title' => [
            'maxLength' => 30,
        ],
        'header_body' => [
            'maxLength' => 200,
        ],
        'header_title' => [
            'maxLength' => 30,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $footer_body {
        set {
            $this->assigning('footer_body', $value);
            $this->footer_body = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $footer_title {
        set {
            $this->assigning('footer_title', $value);
            $this->footer_title = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $header_body {
        set {
            $this->assigning('header_body', $value);
            $this->header_body = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $header_title {
        set {
            $this->assigning('header_title', $value);
            $this->header_title = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'footer_body' => $value === '' ? $this->footer_body = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->footer_body = $value : parent::assignMember($name, $value)),
            'footer_title' => $value === '' ? $this->footer_title = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->footer_title = $value : parent::assignMember($name, $value)),
            'header_body' => $value === '' ? $this->header_body = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->header_body = $value : parent::assignMember($name, $value)),
            'header_title' => $value === '' ? $this->header_title = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->header_title = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
