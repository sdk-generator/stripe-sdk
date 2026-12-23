<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Network12;

final class PostTestHelpersTreasuryReceivedCreditsBody extends DTO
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

    public PostTestHelpersTreasuryReceivedCreditsBodyInitiatingPaymentMethodDetails $initiating_payment_method_details;

    #[Required]
    public Network12 $network;
}
