<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Climate\Orders\ByOrder;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Climate\Orders\ByOrder\Post\Beneficiary\Option1;

final class Post extends DTO
{
    public string|Option1 $beneficiary;

    public StringMap $expand;

    public StringMap $metadata;
}
