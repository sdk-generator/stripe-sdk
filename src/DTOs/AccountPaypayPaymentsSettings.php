<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;
use \StripeSDK\Enums\AccountPaypayPaymentsSettingsGoodsType;

final class AccountPaypayPaymentsSettings extends DTO
{
    public Strings $additional_files;

    public AccountPaypayPaymentsSettingsGoodsType $goods_type;

    public AccountPaypaySiteSettings $site;
}
