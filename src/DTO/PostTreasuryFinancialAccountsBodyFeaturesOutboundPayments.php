<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryFinancialAccountsBodyFeaturesOutboundPayments extends DTO
{
    public PostTreasuryFinancialAccountsBodyFeaturesOutboundPaymentsAch $ach;

    public PostTreasuryFinancialAccountsBodyFeaturesOutboundPaymentsUsDomesticWire $us_domestic_wire;
}
