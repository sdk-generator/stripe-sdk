<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - financial_connections.account_owner.Object
 */
enum AccountOwnerEnum: string
{
    case FinancialConnectionsaccountOwner = 'financial_connections.account_owner';
}
