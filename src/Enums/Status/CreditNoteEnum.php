<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of this credit note, one of `issued` or `void`. Learn more about [voiding credit notes](https://docs.stripe.com/billing/invoices/credit-notes#voiding).
 *
 * Used by:
 * - credit_note.Status
 */
enum CreditNoteEnum: string
{
    case Issued = 'issued';
    case Void_ = 'void';
}
