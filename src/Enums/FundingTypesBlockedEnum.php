<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - payment_pages_private_card_payment_method_options_resource_restrictions.Funding_types_blockedItem
 * - V1.Checkout.Sessions.Post.Payment_method_options.Card.Restrictions.Funding_types_blockedItem
 */
enum FundingTypesBlockedEnum: string
{
    case Credit = 'credit';
    case Debit = 'debit';
    case Prepaid = 'prepaid';
}
