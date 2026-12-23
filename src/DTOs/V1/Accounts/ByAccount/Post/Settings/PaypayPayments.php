<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments\Site;
use \StripeSDK\Enums\V1\Accounts\ByAccount\Post\Settings\PaypayPaymentsGoodsType;

final class PaypayPayments extends DTO
{
    public StringMap $additional_files;

    public PaypayPaymentsGoodsType $goods_type;

    public Site $site;
}
