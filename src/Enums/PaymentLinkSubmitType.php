<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentLinkSubmitType: string
{
    case Auto = 'auto';
    case Book = 'book';
    case Donate = 'donate';
    case Pay = 'pay';
    case Subscribe = 'subscribe';
}
