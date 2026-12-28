<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post\Restrictions;

final class Post extends DTO
{
    public bool $active;

    public StringMap $expand;

    public string|stdClass $metadata;

    public Restrictions $restrictions;
}
