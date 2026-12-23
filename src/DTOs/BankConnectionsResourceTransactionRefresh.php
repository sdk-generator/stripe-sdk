<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BankConnectionsResourceTransactionRefreshStatus;

final class BankConnectionsResourceTransactionRefresh extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public int $last_attempted_at;

    public ?int $next_refresh_available_at;

    #[Required]
    public BankConnectionsResourceTransactionRefreshStatus $status;
}
