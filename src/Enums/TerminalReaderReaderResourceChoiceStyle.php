<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TerminalReaderReaderResourceChoiceStyle: string
{
    case Primary = 'primary';
    case Secondary = 'secondary';
}
