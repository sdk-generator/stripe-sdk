<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\MandateData;

/**
 * customer_acceptance_param
 */
final class CustomerAcceptanceDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    protected const array VALIDATION = [
        'type' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Format: unix-time
     */
    public int $accepted_at;
    public \stdClass $offline;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\MandateData\CustomerAcceptance\AcceptanceOnlineDTO $online;
    public \StripeSDK\Enums\Type\CustomerAcceptanceEnum $type {
        set {
            $this->assigning('type', $value);
            $this->type = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accepted_at' => is_int($value) ? $this->accepted_at = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\CustomerAcceptanceEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
