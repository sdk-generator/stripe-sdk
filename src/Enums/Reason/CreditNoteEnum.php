<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * Reason for issuing this credit note, one of `duplicate`, `fraudulent`, `order_change`, or `product_unsatisfactory`
 *
 * Used by:
 * - credit_note.Reason
 * - V1.CreditNotes.Post.Reason
 * - V1.CreditNotes.Preview.Get.Query.Reason
 * - V1.CreditNotes.Preview.Lines.Get.Query.Reason
 */
enum CreditNoteEnum: string
{
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case OrderChange = 'order_change';
    case ProductUnsatisfactory = 'product_unsatisfactory';
}
