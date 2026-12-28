<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments\Site;
use \StripeSDK\Enums\AccountPaypayPaymentsSettingsGoodsType;

final class PaypayPayments extends DTO
{
    public StringMap $additional_files;

    public AccountPaypayPaymentsSettingsGoodsType $goods_type;

    public Site $site;
}
