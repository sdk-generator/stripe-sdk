<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostForwardingRequestsBodyRequestHeadersItem extends DTO
{
    #[Required, Length(max: 5000)]
    public string $name;

    #[Required, Length(max: 5000)]
    public string $value;
}
