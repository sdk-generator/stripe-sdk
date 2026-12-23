<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink;

enum PostSubmitType: string
{
    case Auto = 'auto';
    case Book = 'book';
    case Donate = 'donate';
    case Pay = 'pay';
    case Subscribe = 'subscribe';
}
