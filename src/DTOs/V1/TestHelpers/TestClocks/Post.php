<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\TestClocks;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $customer;

    public StringMap $expand;

    #[Required]
    public int $frozen_time;

    #[Length(max: 300)]
    public string $name;
}
