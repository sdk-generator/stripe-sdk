<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Topups;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Topups\Post\PaymentMethodOptions;

final class Post extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $payment_method;

    public PaymentMethodOptions $payment_method_options;

    #[Length(max: 5000)]
    public string $source;

    #[Length(max: 15)]
    public string $statement_descriptor;

    public string $transfer_group;
}
