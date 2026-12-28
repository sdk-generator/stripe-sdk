<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Get\Query\Created;

use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public int $gt;

    public int $gte;

    public int $lt;

    public int $lte;
}
