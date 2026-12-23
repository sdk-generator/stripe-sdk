<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BankConnectionsResourceOwnershipRefreshStatus;

final class BankConnectionsResourceOwnershipRefresh extends DTO
{
    #[Required]
    public int $last_attempted_at;

    public ?int $next_refresh_available_at;

    #[Required]
    public BankConnectionsResourceOwnershipRefreshStatus $status;
}
