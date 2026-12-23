<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class FundingInstructions extends DTO
{
    #[Required]
    public FundingInstructionsBankTransfer $bank_transfer;

    #[Required, Length(max: 5000)]
    public string $currency;

    #[Wire('funding_type')]
    public const string FUNDING_TYPE = 'bank_transfer';

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'funding_instructions';
}
