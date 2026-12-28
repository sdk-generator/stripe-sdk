<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Forwarding\Requests\Post\Request\Headers;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Length(max: 5000)]
    public string $name;

    #[Required, Length(max: 5000)]
    public string $value;
}
