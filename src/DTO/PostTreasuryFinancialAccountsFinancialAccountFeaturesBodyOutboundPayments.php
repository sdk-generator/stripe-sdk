<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyOutboundPayments extends DTO
{
    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyOutboundPaymentsAch $ach;

    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyOutboundPaymentsUsDomesticWire $us_domestic_wire;
}
