<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of automatic transfer rule.
 *
 * Used by:
 * - balance_settings_resource_automatic_transfer_rule.Type
 * - CurrencyValueDTOVariant1Item.Type
 */
enum TransferRuleEnum: string
{
    case TransferAll = 'transfer_all';
    case TransferUpToAmount = 'transfer_up_to_amount';
}
