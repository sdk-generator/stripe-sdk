<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSourcesBodyRedirect extends DTO
{
    #[Required]
    public string $return_url;
}
