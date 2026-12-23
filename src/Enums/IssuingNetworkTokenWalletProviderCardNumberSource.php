<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingNetworkTokenWalletProviderCardNumberSource: string
{
    case App = 'app';
    case Manual = 'manual';
    case OnFile = 'on_file';
    case Other = 'other';
}
