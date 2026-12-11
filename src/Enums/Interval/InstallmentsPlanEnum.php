<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Interval;

/**
 * For `fixed_count` installment plans, this is the interval between installment payments your customer will make to their credit card.
 * One of `month`.
 *
 * Used by:
 * - payment_method_details_card_installments_plan.Interval
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_installment_plan.Interval
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Card.Installments.Plan.Interval
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Card.Installments.Plan.Interval
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Installments.Plan.Interval
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Installments.Plan.Interval
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Installments.Plan.Interval
 * - V1.TestHelpers.ConfirmationTokens.Post.Payment_method_options.Card.Installments.Plan.Interval
 */
enum InstallmentsPlanEnum: string
{
    case Month = 'month';
}
