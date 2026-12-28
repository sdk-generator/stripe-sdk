<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\ReceivedCredits;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\ReceivedCredits\Post\InitiatingPaymentMethodDetails;
use \StripeSDK\Enums\V1\TestHelpers\Treasury\ReceivedCredits\PostNetwork;

final class Post extends DTO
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

    public InitiatingPaymentMethodDetails $initiating_payment_method_details;

    #[Required]
    public PostNetwork $network;
}
