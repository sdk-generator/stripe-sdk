<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CreditNoteType: string
{
    case MixedModel = 'mixed';
    case PostPayment = 'post_payment';
    case PrePayment = 'pre_payment';
}
