<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Type102;

final class PostTaxIdsBody extends DTO
{
    public StringMap $expand;

    public PostTaxIdsBodyOwner $owner;

    #[Required, Length(max: 5000)]
    public Type102 $type;

    #[Required]
    public string $value;
}
