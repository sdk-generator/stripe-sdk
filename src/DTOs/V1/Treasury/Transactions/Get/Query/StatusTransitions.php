<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\StatusTransitions\PostedAt\Option1;

final class StatusTransitions extends DTO
{
    public int|Option1 $posted_at;
}
