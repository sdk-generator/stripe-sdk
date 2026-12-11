<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TaxBehavior;

/**
 * Only required if a [default tax behavior](https://docs.stripe.com/tax/products-prices-tax-categories-tax-behavior#setting-a-default-tax-behavior-(recommended)) was not provided in the Stripe Tax settings. Specifies whether the price is considered inclusive of taxes or exclusive of taxes. One of `inclusive`, `exclusive`, or `unspecified`. Once specified as either `inclusive` or `exclusive`, it cannot be changed.
 *
 * Used by:
 * - currency_option.Tax_behavior
 * - price.Tax_behavior
 * - shipping_rate.Tax_behavior
 * - shipping_rate_currency_option.Tax_behavior
 * - V1.Checkout.Sessions.Post.Line_itemsItem.Price_data.Tax_behavior
 * - V1.Checkout.Sessions.Post.Shipping_optionsItem.Shipping_rate_data.Fixed_amount.Currency_optionsValue.Tax_behavior
 * - V1.Checkout.Sessions.Post.Shipping_optionsItem.Shipping_rate_data.Tax_behavior
 * - V1.Checkout.Sessions.BySession.Post.Line_itemsItem.Price_data.Tax_behavior
 * - V1.Checkout.Sessions.BySession.Post.Shipping_optionsItem.Shipping_rate_data.Fixed_amount.Currency_optionsValue.Tax_behavior
 * - V1.Checkout.Sessions.BySession.Post.Shipping_optionsItem.Shipping_rate_data.Tax_behavior
 * - V1.Customers.ByCustomer.Subscriptions.Post.Add_invoice_itemsItem.Price_data.Tax_behavior
 * - V1.Customers.ByCustomer.Subscriptions.Post.ItemsItem.Price_data.Tax_behavior
 * - and 41 more
 */
enum CurrencyOptionEnum: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
