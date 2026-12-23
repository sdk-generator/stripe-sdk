<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesOutboundPayments extends DTO
{
    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesOutboundPaymentsAch $ach;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesOutboundPaymentsUsDomesticWire $us_domestic_wire;
}
