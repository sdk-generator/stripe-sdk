<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

/**
 * IssuingAuthorizationTreasury
 */
final class AuthorizationTreasury extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'received_credits',
        'received_debits',
    ];

    protected const array VALIDATION = [
        'transaction' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The array of [ReceivedCredits](https://docs.stripe.com/api/treasury/received_credits) associated with this authorization
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $received_credits;
    /**
     * The array of [ReceivedDebits](https://docs.stripe.com/api/treasury/received_debits) associated with this authorization
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $received_debits;
    /**
     * The Treasury [Transaction](https://docs.stripe.com/api/treasury/transactions) associated with this authorization
     */
    public ?string $transaction {
        set {
            $this->assigning('transaction', $value);
            $this->transaction = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'received_credits' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->received_credits = $list : parent::assignMember($name, $value),
            'received_debits' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->received_debits = $list : parent::assignMember($name, $value),
            'transaction' => $value === null || is_string($value) ? $this->transaction = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
