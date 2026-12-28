<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodDomains;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Required, Length(max: 5000)]
    public string $domain_name;

    public bool $enabled;

    public StringMap $expand;
}
