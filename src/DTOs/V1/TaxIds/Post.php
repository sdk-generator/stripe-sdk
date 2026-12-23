<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TaxIds;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TaxIds\Post\Owner;
use \StripeSDK\Enums\Type102;

final class Post extends DTO
{
    public StringMap $expand;

    public Owner $owner;

    #[Required, Length(max: 5000)]
    public Type102 $type;

    #[Required]
    public string $value;
}
