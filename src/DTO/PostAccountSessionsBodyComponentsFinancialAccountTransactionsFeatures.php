<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsFinancialAccountTransactionsFeatures extends DTO
{
    public bool $card_spend_dispute_management;
}
