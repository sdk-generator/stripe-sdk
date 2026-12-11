<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Category;

/**
 * Type of the line item.
 *
 * Used by:
 * - payment_flows_private_payment_methods_paypal_amount_details_line_item_payment_method_options.Category
 * - V1.PaymentIntents.Post.Amount_details.Line_itemsItem.Payment_method_options.Paypal.Category
 * - V1.PaymentIntents.ByIntent.Post.Amount_details.Line_itemsItem.Payment_method_options.Paypal.Category
 * - V1.PaymentIntents.ByIntent.Capture.Post.Amount_details.Line_itemsItem.Payment_method_options.Paypal.Category
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Amount_details.Line_itemsItem.Payment_method_options.Paypal.Category
 * - V1.PaymentIntents.ByIntent.IncrementAuthorization.Post.Amount_details.Line_itemsItem.Payment_method_options.Paypal.Category
 */
enum MethodOptionsEnum: string
{
    case DigitalGoods = 'digital_goods';
    case Donation = 'donation';
    case PhysicalGoods = 'physical_goods';
}
