<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Forwarding\Requests\Get\Query;

use \SDKRuntime\Models\DTO;

final class Created extends DTO
{
    public int $gt;

    public int $gte;

    public int $lt;

    public int $lte;
}
