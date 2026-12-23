<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesOutboundTransfers extends DTO
{
    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesOutboundTransfersAch $ach;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesOutboundTransfersUsDomesticWire $us_domestic_wire;
}
