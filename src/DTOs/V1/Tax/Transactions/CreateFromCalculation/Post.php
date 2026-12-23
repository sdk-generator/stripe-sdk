<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Transactions\CreateFromCalculation;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Required, Length(max: 5000)]
    public string $calculation;

    public StringMap $expand;

    public StringMap $metadata;

    public int $posted_at;

    #[Required, Length(max: 500)]
    public string $reference;
}
