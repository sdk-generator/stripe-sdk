<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalReadersReaderCollectPaymentMethodBody extends DTO
{
    public PostTerminalReadersReaderCollectPaymentMethodBodyCollectConfig $collect_config;

    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $payment_intent;
}
