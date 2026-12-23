<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTestHelpersTreasuryReceivedDebitsBody extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public PostTestHelpersTreasuryReceivedDebitsBodyInitiatingPaymentMethodDetails $initiating_payment_method_details;

    #[Wire('network')]
    public const string NETWORK = 'ach';
}
