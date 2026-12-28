<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\ValueListItems;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required, Length(max: 800)]
    public string $value;

    #[Required, Length(max: 5000)]
    public string $value_list;
}
