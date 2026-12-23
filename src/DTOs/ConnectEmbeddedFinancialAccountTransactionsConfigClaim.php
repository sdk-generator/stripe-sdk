<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedFinancialAccountTransactionsConfigClaim extends DTO
{
    #[Required]
    public bool $enabled;

    #[Required]
    public ConnectEmbeddedFinancialAccountTransactionsFeatures $features;
}
