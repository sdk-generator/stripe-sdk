<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum MicrodepositType: string
{
    case Amounts = 'amounts';
    case DescriptorCode = 'descriptor_code';
}
