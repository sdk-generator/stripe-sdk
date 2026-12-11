<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of invoicing rule.
 *
 * Used by:
 * - invoicing_rule.Type
 */
enum InvoicingRuleEnum: string
{
    case DeferUntilCreditedItemsResolved = 'defer_until_credited_items_resolved';
}
