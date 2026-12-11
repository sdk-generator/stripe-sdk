<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Determines if the amount includes the IOF tax.
 *
 * Used by:
 * - checkout_pix_payment_method_options.Amount_includes_iof
 * - invoice_payment_method_options_pix.Amount_includes_iof
 * - mandate_pix.Amount_includes_iof
 * - payment_flows_automatic_payment_methods_payment_intent.Allow_redirects
 * - payment_flows_automatic_payment_methods_setup_intent.Allow_redirects
 * - payment_method_options_mandate_options_pix.Amount_includes_iof
 * - payment_method_options_pix.Amount_includes_iof
 * - subscription_payment_method_options_mandate_options_pix.Amount_includes_iof
 * - V1.Checkout.Sessions.Post.Payment_method_options.Pix.Amount_includes_iof
 * - V1.Checkout.Sessions.Post.Payment_method_options.Pix.Mandate_options.Amount_includes_iof
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Pix.Mandate_options.Amount_includes_iof
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Pix.Mandate_options.Amount_includes_iof
 * - and 15 more
 */
enum AmountIncludesIofEnum: string
{
    case Always = 'always';
    case Never_ = 'never';
}
