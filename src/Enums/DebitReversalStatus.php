<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DebitReversalStatus: string
{
    case Failed = 'failed';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
}
