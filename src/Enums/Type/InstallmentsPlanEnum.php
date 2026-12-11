<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of installment plan, one of `fixed_count`, `bonus`, or `revolving`.
 *
 * Used by:
 * - payment_method_details_card_installments_plan.Type
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_installment_plan.Type
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Card.Installments.Plan.Type
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Card.Installments.Plan.Type
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Installments.Plan.Type
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Installments.Plan.Type
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Installments.Plan.Type
 * - V1.TestHelpers.ConfirmationTokens.Post.Payment_method_options.Card.Installments.Plan.Type
 */
enum InstallmentsPlanEnum: string
{
    case Bonus = 'bonus';
    case FixedCount = 'fixed_count';
    case Revolving = 'revolving';
}
