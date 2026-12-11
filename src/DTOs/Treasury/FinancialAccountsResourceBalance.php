<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

/**
 * BalanceResource
 *
 * Balance information for the FinancialAccount
 */
final class FinancialAccountsResourceBalance extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cash',
        'inbound_pending',
        'outbound_pending',
    ];

    /**
     * Funds the user can spend right now.
     */
    public \StripeSDK\DTOs\Treasury\FinancialAccountsResourceBalance\CashMap $cash;
    /**
     * Funds not spendable yet, but will become available at a later time.
     */
    public \StripeSDK\DTOs\Treasury\FinancialAccountsResourceBalance\InboundPendingMap $inbound_pending;
    /**
     * Funds in the account, but not spendable because they are being held for pending outbound flows.
     */
    public \StripeSDK\DTOs\Treasury\FinancialAccountsResourceBalance\OutboundPendingMap $outbound_pending;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cash' => $value instanceof \stdClass ? $this->cash = new \StripeSDK\DTOs\Treasury\FinancialAccountsResourceBalance\CashMap($value) : parent::assignMember($name, $value),
            'inbound_pending' => $value instanceof \stdClass ? $this->inbound_pending = new \StripeSDK\DTOs\Treasury\FinancialAccountsResourceBalance\InboundPendingMap($value) : parent::assignMember($name, $value),
            'outbound_pending' => $value instanceof \stdClass ? $this->outbound_pending = new \StripeSDK\DTOs\Treasury\FinancialAccountsResourceBalance\OutboundPendingMap($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
