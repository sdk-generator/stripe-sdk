<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\ServiceNotAsDescribed;

/**
 * service_not_as_described
 */
final class AsDescribedDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'cancellation_reason' => [
            'maxLength' => 2500,
        ],
        'explanation' => [
            'maxLength' => 2500,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $additional_documentation;
    /**
     * Format: unix-time
     */
    public int|\SDKGenerator\Runtime\Clear $canceled_at;
    public string|\SDKGenerator\Runtime\Clear $cancellation_reason {
        set {
            $this->assigning('cancellation_reason', $value);
            $this->cancellation_reason = $value;
        }
    }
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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additional_documentation' => $value === '' ? $this->additional_documentation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->additional_documentation = $value : parent::assignMember($name, $value)),
            'canceled_at' => $value === '' ? $this->canceled_at = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->canceled_at = $value : parent::assignMember($name, $value)),
            'cancellation_reason' => $value === '' ? $this->cancellation_reason = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->cancellation_reason = $value : parent::assignMember($name, $value)),
            'explanation' => $value === '' ? $this->explanation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->explanation = $value : parent::assignMember($name, $value)),
            'received_at' => $value === '' ? $this->received_at = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->received_at = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
