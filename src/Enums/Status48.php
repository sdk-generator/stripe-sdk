<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status48: string
{
    case Failed = 'failed';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
}
