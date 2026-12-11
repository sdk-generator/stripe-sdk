<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Category;

/**
 * The category of this credit grant. This is for tracking purposes and isn't displayed to the customer.
 *
 * Used by:
 * - billing.credit_grant.Category
 * - V1.Billing.CreditGrants.Post.Category
 */
enum CreditGrantEnum: string
{
    case Paid = 'paid';
    case Promotional = 'promotional';
}
