<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence;

/**
 * no_valid_authorization
 */
final class ValidAuthorizationDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'explanation' => [
            'maxLength' => 2500,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $additional_documentation;
    public string|\SDKGenerator\Runtime\Clear $explanation {
        set {
            $this->assigning('explanation', $value);
            $this->explanation = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additional_documentation' => $value === '' ? $this->additional_documentation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->additional_documentation = $value : parent::assignMember($name, $value)),
            'explanation' => $value === '' ? $this->explanation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->explanation = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
