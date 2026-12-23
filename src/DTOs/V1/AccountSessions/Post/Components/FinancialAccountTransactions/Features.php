<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components\FinancialAccountTransactions;

use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    public bool $card_spend_dispute_management;
}
