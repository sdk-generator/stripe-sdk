<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The `type` of the balance. An additional hash is included on the balance with a name matching this value.
 *
 * Used by:
 * - bank_connections_resource_balance.Type
 */
enum ResourceBalanceEnum: string
{
    case Cash = 'cash';
    case Credit = 'credit';
}
