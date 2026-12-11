<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Category;

/**
 * The type of the account. Account category is further divided in `subcategory`.
 *
 * Used by:
 * - financial_connections.account.Category
 */
enum ConnectionsAccountEnum: string
{
    case Cash = 'cash';
    case Credit = 'credit';
    case Investment = 'investment';
    case Other = 'other';
}
