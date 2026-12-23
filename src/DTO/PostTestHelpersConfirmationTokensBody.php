<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\SetupFutureUsage4;

final class PostTestHelpersConfirmationTokensBody extends DTO
{
    public StringMap $expand;

    #[Length(max: 5000)]
    public string $payment_method;

    public PostTestHelpersConfirmationTokensBodyPaymentMethodData $payment_method_data;

    public PostTestHelpersConfirmationTokensBodyPaymentMethodOptions $payment_method_options;

    public string $return_url;

    public SetupFutureUsage4 $setup_future_usage;

    public PostTestHelpersConfirmationTokensBodyShipping $shipping;
}
