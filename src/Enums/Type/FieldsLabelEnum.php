<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the label.
 *
 * Used by:
 * - payment_links_resource_custom_fields_label.Type
 * - payment_pages_checkout_session_custom_fields_label.Type
 * - payments_primitives_payment_records_resource_processor_details.Type
 * - V1.Checkout.Sessions.Post.Custom_fieldsItem.Label.Type
 * - V1.PaymentLinks.Post.Custom_fieldsItem.Label.Type
 * - V1.PaymentLinks.ByPaymentLink.Post.Custom_fieldsItem.Label.Type
 * - V1.PaymentRecords.ReportPayment.Post.Payment_method_details.Type
 * - V1.PaymentRecords.ReportPayment.Post.Processor_details.Type
 * - V1.PaymentRecords.ById.ReportPaymentAttempt.Post.Payment_method_details.Type
 * - V1.PaymentRecords.ById.ReportRefund.Post.Processor_details.Type
 */
enum FieldsLabelEnum: string
{
    case Custom = 'custom';
}
