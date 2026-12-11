<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - credit_note.Object
 */
enum CreditNoteEnum: string
{
    case CreditNote = 'credit_note';
}
