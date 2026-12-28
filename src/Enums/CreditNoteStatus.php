<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CreditNoteStatus: string
{
    case Issued = 'issued';
    case VoidModel = 'void';
}
