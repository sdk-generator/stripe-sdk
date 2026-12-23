<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Transfers;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Transfers\PostSourceType;

final class Post extends DTO
{
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    #[Required]
    public string $destination;

    public StringMap $expand;

    public StringMap $metadata;

    public string $source_transaction;

    #[Length(max: 5000)]
    public PostSourceType $source_type;

    public string $transfer_group;
}
