<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of this credit note, one of `pre_payment` or `post_payment`. A `pre_payment` credit note means it was issued when the invoice was open. A `post_payment` credit note means it was issued when the invoice was paid.
 *
 * Used by:
 * - credit_note.Type
 */
enum CreditNoteEnum: string
{
    case Mixed_ = 'mixed';
    case PostPayment = 'post_payment';
    case PrePayment = 'pre_payment';
}
