<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of financial address
 *
 * Used by:
 * - treasury_financial_accounts_resource_financial_address.Type
 */
enum ResourceFinancialAddressEnum: string
{
    case Aba = 'aba';
}
