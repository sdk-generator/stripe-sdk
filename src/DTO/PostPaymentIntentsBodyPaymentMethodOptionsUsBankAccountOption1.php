<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{SetupFutureUsage7, TransactionPurpose2, VerificationMethod};

final class PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1 extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnections $financial_connections;

    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1MandateOptions $mandate_options;

    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1Networks $networks;

    public SetupFutureUsage7 $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public TransactionPurpose2 $transaction_purpose;

    public VerificationMethod $verification_method;
}
