<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - treasury.financial_account.Object
 */
enum FinancialAccountEnum: string
{
    case TreasuryfinancialAccount = 'treasury.financial_account';
}
