<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostCustomersCustomerFundingInstructionsBody extends DTO
{
    #[Required]
    public PostCustomersCustomerFundingInstructionsBodyBankTransfer $bank_transfer;

    #[Required]
    public string $currency;

    public StringMap $expand;

    #[Wire('funding_type')]
    public const string FUNDING_TYPE = 'bank_transfer';
}
