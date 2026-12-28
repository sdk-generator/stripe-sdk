<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TreasuryTransactionsResourceAbstractTransactionResourceStatusTransitions extends DTO
{
    public ?int $posted_at;

    public ?int $void_at;
}
