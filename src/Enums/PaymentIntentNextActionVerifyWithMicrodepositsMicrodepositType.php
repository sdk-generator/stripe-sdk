<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentNextActionVerifyWithMicrodepositsMicrodepositType: string
{
    case Amounts = 'amounts';
    case DescriptorCode = 'descriptor_code';
}
