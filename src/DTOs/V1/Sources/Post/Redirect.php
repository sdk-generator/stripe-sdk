<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Redirect extends DTO
{
    #[Required]
    public string $return_url;
}
