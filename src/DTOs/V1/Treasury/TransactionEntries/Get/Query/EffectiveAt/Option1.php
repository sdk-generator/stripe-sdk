<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query\EffectiveAt;

use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public int $gt;

    public int $gte;

    public int $lt;

    public int $lte;
}
