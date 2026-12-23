<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{SetupFutureUsage, VerificationMethod2};

final class PostCheckoutSessionsBodyPaymentMethodOptionsUsBankAccount extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsUsBankAccountFinancialConnections $financial_connections;

    public SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public VerificationMethod2 $verification_method;
}
