<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ApplePay\Domains;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Required]
    public string $domain_name;

    public StringMap $expand;
}
