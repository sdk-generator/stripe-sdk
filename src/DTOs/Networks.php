<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * networks
 */
final class Networks extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'available',
    ];

    protected const array VALIDATION = [
        'preferred' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * All networks available for selection via [payment_method_options.card.network](/api/payment_intents/confirm#confirm_payment_intent-payment_method_options-card-network).
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $available;
    /**
     * The preferred network for co-branded cards. Can be `cartes_bancaires`, `mastercard`, `visa` or `invalid_preference` if requested network is not valid for the card.
     */
    public ?string $preferred {
        set {
            $this->assigning('preferred', $value);
            $this->preferred = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'available' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->available = $list : parent::assignMember($name, $value),
            'preferred' => $value === null || is_string($value) ? $this->preferred = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
