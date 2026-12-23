<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\GoodsType;

final class PostAccountsAccountBodySettingsPaypayPayments extends DTO
{
    public StringMap $additional_files;

    public GoodsType $goods_type;

    public PostAccountsAccountBodySettingsPaypayPaymentsSite $site;
}
