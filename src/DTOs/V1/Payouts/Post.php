<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Payouts;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\SourceType;
use \StripeSDK\Enums\V1\Payouts\PostMethod;

final class Post extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    public string $destination;

    public StringMap $expand;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public PostMethod $method;

    public string $payout_method;

    #[Length(max: 5000)]
    public SourceType $source_type;

    #[Length(max: 22)]
    public string $statement_descriptor;
}
