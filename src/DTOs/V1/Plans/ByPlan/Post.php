<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Plans\ByPlan;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public bool $active;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $nickname;

    #[Length(max: 5000)]
    public string $product;

    public int $trial_period_days;
}
