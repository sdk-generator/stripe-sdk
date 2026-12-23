<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1 extends DTO
{
    public PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnections $financial_connections;

    public VerificationMethod $verification_method;
}
