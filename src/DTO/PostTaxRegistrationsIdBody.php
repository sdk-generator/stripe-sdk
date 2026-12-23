<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTaxRegistrationsIdBody extends DTO
{
    public string|int $active_from;

    public StringMap $expand;

    public string|int $expires_at;
}
