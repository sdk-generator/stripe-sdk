<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\{
    FinancialConnections, MandateOptions, Networks
};
use \StripeSDK\Enums\VerificationMethod;

final class UsBankAccount extends DTO
{
    public FinancialConnections $financial_connections;

    public MandateOptions $mandate_options;

    public Networks $networks;

    public VerificationMethod $verification_method;
}
