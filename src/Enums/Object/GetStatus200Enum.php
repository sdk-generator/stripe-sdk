<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - V1.Charges.Search.GetStatus200.Object
 * - V1.Customers.Search.GetStatus200.Object
 * - V1.Invoices.Search.GetStatus200.Object
 * - V1.PaymentIntents.Search.GetStatus200.Object
 * - V1.Prices.Search.GetStatus200.Object
 * - V1.Products.Search.GetStatus200.Object
 * - V1.Subscriptions.Search.GetStatus200.Object
 */
enum GetStatus200Enum: string
{
    case SearchResult = 'search_result';
}
