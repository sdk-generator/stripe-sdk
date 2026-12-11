<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of the refund, one of `refund` or `payment_record_refund`.
 *
 * Used by:
 * - credit_note_refund.Type
 * - V1.CreditNotes.Post.RefundsItem.Type
 * - V1.CreditNotes.Preview.Get.Query.RefundsItem.Type
 * - V1.CreditNotes.Preview.Lines.Get.Query.RefundsItem.Type
 */
enum NoteRefundEnum: string
{
    case PaymentRecordRefund = 'payment_record_refund';
    case Refund = 'refund';
}
