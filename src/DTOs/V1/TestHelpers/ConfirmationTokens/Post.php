<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\{PaymentMethodData, PaymentMethodOptions, Shipping};
use \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\PostSetupFutureUsage;

final class Post extends DTO
{
    public StringMap $expand;

    #[Length(max: 5000)]
    public string $payment_method;

    public PaymentMethodData $payment_method_data;

    public PaymentMethodOptions $payment_method_options;

    public string $return_url;

    public PostSetupFutureUsage $setup_future_usage;

    public Shipping $shipping;
}
