<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\VerifyMicrodeposits;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IntegerMap, StringMap};

final class Post extends DTO
{
    public IntegerMap $amounts;

    #[Length(max: 5000)]
    public string $client_secret;

    #[Length(max: 5000)]
    public string $descriptor_code;

    public StringMap $expand;
}
