<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Result2: string
{
    case Indeterminate = 'indeterminate';
    case LikelyDeliverable = 'likely_deliverable';
    case LikelyUndeliverable = 'likely_undeliverable';
}
