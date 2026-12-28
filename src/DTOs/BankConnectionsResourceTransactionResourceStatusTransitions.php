<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BankConnectionsResourceTransactionResourceStatusTransitions extends DTO
{
    public ?int $posted_at;

    public ?int $void_at;
}
