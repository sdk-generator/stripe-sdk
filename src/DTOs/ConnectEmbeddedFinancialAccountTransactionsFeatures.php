<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedFinancialAccountTransactionsFeatures extends DTO
{
    #[Required]
    public bool $card_spend_dispute_management;
}
