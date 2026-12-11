<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AccountType;

/**
 * Used by:
 * - BankAccountDTO4Variant1.Account_type
 * - BankAccountDTO5Variant1.Account_type
 * - V1.Accounts.ByAccount.BankAccounts.ById.Post.Account_type
 * - BankAccountDTO6Variant1.Account_type
 * - V1.Accounts.ByAccount.ExternalAccounts.ById.Post.Account_type
 * - V1.ExternalAccounts.ById.Post.Account_type
 * - V1.Tokens.Post.Bank_account.Account_type
 */
enum DTO4Variant1Enum: string
{
    case Checking = 'checking';
    case Futsu = 'futsu';
    case Savings = 'savings';
    case Toza = 'toza';
}
