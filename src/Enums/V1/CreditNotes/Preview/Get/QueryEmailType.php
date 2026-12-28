<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\CreditNotes\Preview\Get;

enum QueryEmailType: string
{
    case CreditNote = 'credit_note';
    case None = 'none';
}
