<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyOutboundTransfers extends DTO
{
    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyOutboundTransfersAch $ach;

    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyOutboundTransfersUsDomesticWire $us_domestic_wire;
}
