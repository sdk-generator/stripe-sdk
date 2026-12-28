<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\FundingInstructions;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\FundingInstructions\Post\BankTransfer;

final class Post extends DTO
{
    #[Required]
    public BankTransfer $bank_transfer;

    #[Required]
    public string $currency;

    public StringMap $expand;

    #[Wire('funding_type')]
    public const string FUNDING_TYPE = 'bank_transfer';
}
