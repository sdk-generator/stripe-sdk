<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostEphemeralKeysBody extends DTO
{
    #[Length(max: 5000)]
    public string $customer;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $issuing_card;

    #[Length(max: 5000)]
    public string $nonce;

    #[Length(max: 5000)]
    public string $verification_session;
}
