<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetTreasuryTransactionsQueryStatusTransitions extends DTO
{
    public int|GetTreasuryTransactionsQueryStatusTransitionsPostedAtOption1 $posted_at;
}
