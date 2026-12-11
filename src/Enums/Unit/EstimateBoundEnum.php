<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Unit;

/**
 * A unit of time.
 *
 * Used by:
 * - shipping_rate_delivery_estimate_bound.Unit
 * - V1.Checkout.Sessions.Post.Shipping_optionsItem.Shipping_rate_data.Delivery_estimate.Maximum.Unit
 * - V1.Checkout.Sessions.Post.Shipping_optionsItem.Shipping_rate_data.Delivery_estimate.Minimum.Unit
 * - V1.Checkout.Sessions.BySession.Post.Shipping_optionsItem.Shipping_rate_data.Delivery_estimate.Maximum.Unit
 * - V1.Checkout.Sessions.BySession.Post.Shipping_optionsItem.Shipping_rate_data.Delivery_estimate.Minimum.Unit
 * - V1.Invoices.Post.Shipping_cost.Shipping_rate_data.Delivery_estimate.Maximum.Unit
 * - V1.Invoices.Post.Shipping_cost.Shipping_rate_data.Delivery_estimate.Minimum.Unit
 * - V1.Invoices.ByInvoice.Post.Shipping_cost.Shipping_rate_data.Delivery_estimate.Maximum.Unit
 * - V1.Invoices.ByInvoice.Post.Shipping_cost.Shipping_rate_data.Delivery_estimate.Minimum.Unit
 * - V1.ShippingRates.Post.Delivery_estimate.Maximum.Unit
 * - V1.ShippingRates.Post.Delivery_estimate.Minimum.Unit
 */
enum EstimateBoundEnum: string
{
    case BusinessDay = 'business_day';
    case Day = 'day';
    case Hour = 'hour';
    case Month = 'month';
    case Week = 'week';
}
