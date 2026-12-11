<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of calculation to use on the shipping rate.
 *
 * Used by:
 * - shipping_rate.Type
 * - V1.Checkout.Sessions.Post.Shipping_optionsItem.Shipping_rate_data.Type
 * - V1.Checkout.Sessions.BySession.Post.Shipping_optionsItem.Shipping_rate_data.Type
 * - V1.Invoices.Post.Shipping_cost.Shipping_rate_data.Type
 * - V1.Invoices.ByInvoice.Post.Shipping_cost.Shipping_rate_data.Type
 * - V1.ShippingRates.Post.Type
 */
enum ShippingRateEnum: string
{
    case FixedAmount = 'fixed_amount';
}
