<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountPaypayPaymentsSettingsGoodsType: string
{
    case DigitalContent = 'digital_content';
    case Other = 'other';
}
