<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of account number associated with the account.
 *
 * Used by:
 * - bank_connections_resource_account_number_details.Identifier_type
 */
enum IdentifierTypeEnum: string
{
    case AccountNumber = 'account_number';
    case TokenizedAccountNumber = 'tokenized_account_number';
}
