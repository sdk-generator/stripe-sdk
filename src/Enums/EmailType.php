<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum EmailType: string
{
    case CreditNote = 'credit_note';
    case None = 'none';
}
