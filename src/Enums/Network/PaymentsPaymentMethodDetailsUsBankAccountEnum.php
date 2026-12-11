<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The network rails used. See the [docs](https://docs.stripe.com/treasury/money-movement/timelines) to learn more about money movement timelines for each network type.
 *
 * Used by:
 * - outbound_payments_payment_method_details_us_bank_account.Network
 * - outbound_transfers_payment_method_details_us_bank_account.Network
 * - treasury_outbound_payments_resource_outbound_payment_resource_tracking_details.Type
 * - treasury_outbound_transfers_resource_outbound_transfer_resource_tracking_details.Type
 * - us_bank_account_networks.SupportedItem
 * - V1.PaymentIntents.Post.Payment_method_options.Us_bank_account.Networks.RequestedItem
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Us_bank_account.Networks.RequestedItem
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Us_bank_account.Networks.RequestedItem
 * - V1.SetupIntents.Post.Payment_method_options.Us_bank_account.Networks.RequestedItem
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Us_bank_account.Networks.RequestedItem
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Us_bank_account.Networks.RequestedItem
 * - V1.TestHelpers.Treasury.OutboundPayments.ById.Post.Tracking_details.Type
 * - and 3 more
 */
enum PaymentsPaymentMethodDetailsUsBankAccountEnum: string
{
    case Ach = 'ach';
    case UsDomesticWire = 'us_domestic_wire';
}
