<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - paypal_seller_protection.Dispute_categoriesItem
 */
enum DisputeCategoriesEnum: string
{
    case Fraudulent = 'fraudulent';
    case ProductNotReceived = 'product_not_received';
}
