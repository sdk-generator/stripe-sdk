<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PreviewMode: string
{
    case Next = 'next';
    case Recurring = 'recurring';
}
