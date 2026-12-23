<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;
use \StripeSDK\Enums\GoodsType;

final class AccountPaypayPaymentsSettings extends DTO
{
    public Strings $additional_files;

    public GoodsType $goods_type;

    public AccountPaypaySiteSettings $site;
}
