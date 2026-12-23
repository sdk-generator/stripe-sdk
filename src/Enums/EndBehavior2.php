<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum EndBehavior2: string
{
    case Cancel = 'cancel';
    case Release = 'release';
}
