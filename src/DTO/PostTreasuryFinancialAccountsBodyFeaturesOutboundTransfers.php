<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryFinancialAccountsBodyFeaturesOutboundTransfers extends DTO
{
    public PostTreasuryFinancialAccountsBodyFeaturesOutboundTransfersAch $ach;

    public PostTreasuryFinancialAccountsBodyFeaturesOutboundTransfersUsDomesticWire $us_domestic_wire;
}
