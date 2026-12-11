<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - financial_connections.account_ownership.Object
 */
enum AccountOwnershipEnum: string
{
    case FinancialConnectionsaccountOwnership = 'financial_connections.account_ownership';
}
