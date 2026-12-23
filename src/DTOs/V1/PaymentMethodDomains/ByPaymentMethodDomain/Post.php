<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodDomains\ByPaymentMethodDomain;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public bool $enabled;

    public StringMap $expand;
}
