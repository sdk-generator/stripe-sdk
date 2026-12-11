<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Can be `bank_account` or `card`.
 *
 * Used by:
 * - payout.Type
 * - V1.Accounts.ByAccount.ExternalAccounts.Get.Query.Object
 */
enum PayoutEnum: string
{
    case BankAccount = 'bank_account';
    case Card = 'card';
}
