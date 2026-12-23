<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TerminalReaderReaderResourceToggleValue: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
