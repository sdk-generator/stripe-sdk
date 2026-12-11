<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - portal_customer_update.Allowed_updatesItem
 * - V1.BillingPortal.Configurations.Post.Features.Customer_update.Allowed_updatesItem
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Customer_update.Allowed_updatesItem
 */
enum AllowedUpdatesEnum: string
{
    case Address = 'address';
    case Email = 'email';
    case Name = 'name';
    case Phone = 'phone';
    case Shipping = 'shipping';
    case TaxId = 'tax_id';
}
