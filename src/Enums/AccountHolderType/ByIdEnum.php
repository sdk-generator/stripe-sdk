<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AccountHolderType;

/**
 * The type of entity that holds the account. This can be either `individual` or `company`.
 *
 * Used by:
 * - V1.Accounts.ByAccount.BankAccounts.ById.Post.Account_holder_type
 * - V1.Accounts.ByAccount.ExternalAccounts.ById.Post.Account_holder_type
 * - V1.ExternalAccounts.ById.Post.Account_holder_type
 */
enum ByIdEnum: string
{
    case Empty_ = '';
    case Company = 'company';
    case Individual = 'individual';
}
