<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum QuoteStatus: string
{
    case Accepted = 'accepted';
    case Canceled = 'canceled';
    case Draft = 'draft';
    case Open = 'open';
}
