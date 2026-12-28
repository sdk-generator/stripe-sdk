<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TaxIds;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TaxIds\Post\Owner;
use \StripeSDK\Enums\V1\Customers\ByCustomer\TaxIds\PostType;

final class Post extends DTO
{
    public StringMap $expand;

    public Owner $owner;

    #[Required, Length(max: 5000)]
    public PostType $type;

    #[Required]
    public string $value;
}
