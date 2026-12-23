<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingCreditGrantsIdBody extends DTO
{
    public StringMap $expand;

    public int|string $expires_at;

    public StringMap $metadata;
}
