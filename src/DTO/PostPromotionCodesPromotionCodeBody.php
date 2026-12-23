<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPromotionCodesPromotionCodeBody extends DTO
{
    public bool $active;

    public StringMap $expand;

    public string|stdClass $metadata;

    public PostPromotionCodesPromotionCodeBodyRestrictions $restrictions;
}
