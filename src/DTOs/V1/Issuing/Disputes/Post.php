<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Disputes\Post\{Evidence, Treasury};

final class Post extends DTO
{
    public int $amount;

    public Evidence $evidence;

    public StringMap $expand;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $transaction;

    public Treasury $treasury;
}
