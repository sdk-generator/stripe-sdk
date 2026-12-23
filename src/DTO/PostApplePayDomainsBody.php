<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostApplePayDomainsBody extends DTO
{
    #[Required]
    public string $domain_name;

    public StringMap $expand;
}
