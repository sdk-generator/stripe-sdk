<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Accounts\ByAccount\Post\Settings;

enum PaypayPaymentsGoodsType: string
{
    case DigitalContent = 'digital_content';
    case Other = 'other';
}
