<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\ById;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public bool $active;

    public StringMap $expand;
}
