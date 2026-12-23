<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetForwardingRequestsQueryCreated extends DTO
{
    public int $gt;

    public int $gte;

    public int $lt;

    public int $lte;
}
