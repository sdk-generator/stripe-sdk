<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Sources\ById\Verify;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IntegerMap, StringMap};

final class Post extends DTO
{
    public IntegerMap $amounts;

    public StringMap $expand;
}
