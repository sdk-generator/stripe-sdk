<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - treasury.financial_account_features.Object
 */
enum AccountFeaturesEnum: string
{
    case TreasuryfinancialAccountFeatures = 'treasury.financial_account_features';
}
