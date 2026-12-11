<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence;

/**
 * merchandise_not_as_described
 */
final class AsDescribedDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'explanation' => [
            'maxLength' => 2500,
        ],
        'return_description' => [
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
    /**
     * Format: unix-time
     */
    public int|\SDKGenerator\Runtime\Clear $received_at;
    public string|\SDKGenerator\Runtime\Clear $return_description {
        set {
            $this->assigning('return_description', $value);
            $this->return_description = $value;
        }
    }
    public \StripeSDK\Enums\ReturnStatus\EvidenceCanceledEnum $return_status;
    /**
     * Format: unix-time
     */
    public int|\SDKGenerator\Runtime\Clear $returned_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additional_documentation' => $value === '' ? $this->additional_documentation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->additional_documentation = $value : parent::assignMember($name, $value)),
            'explanation' => $value === '' ? $this->explanation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->explanation = $value : parent::assignMember($name, $value)),
            'received_at' => $value === '' ? $this->received_at = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->received_at = $value : parent::assignMember($name, $value)),
            'return_description' => $value === '' ? $this->return_description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->return_description = $value : parent::assignMember($name, $value)),
            'return_status' => is_string($value) ? $this->return_status = \StripeSDK\Enums\ReturnStatus\EvidenceCanceledEnum::from($value) : parent::assignMember($name, $value),
            'returned_at' => $value === '' ? $this->returned_at = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->returned_at = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
