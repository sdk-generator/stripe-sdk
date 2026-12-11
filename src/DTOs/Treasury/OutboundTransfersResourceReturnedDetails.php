<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

/**
 * TreasuryOutboundTransfersResourceReturnedDetails
 */
final class OutboundTransfersResourceReturnedDetails extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
        'transaction',
    ];

    /**
     * Reason for the return.
     */
    public \StripeSDK\Enums\Code\ReturnedStatusEnum $code;
    /**
     * The Transaction associated with this object.
     */
    public \StripeSDK\DTOs\Treasury\OutboundTransfersResourceReturnedDetails\TransactionDTO $transaction;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = \StripeSDK\Enums\Code\ReturnedStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
