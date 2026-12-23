<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostApplicationFeesIdRefundsBody extends DTO
{
    public int $amount;

    public StringMap $expand;

    public StringMap $metadata;
}
