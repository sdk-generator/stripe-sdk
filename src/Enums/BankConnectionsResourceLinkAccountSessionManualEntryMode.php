<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceLinkAccountSessionManualEntryMode: string
{
    case Automatic = 'automatic';
    case Disabled = 'disabled';
}
