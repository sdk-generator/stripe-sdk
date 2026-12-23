<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class EphemeralKey extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public int $expires;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'ephemeral_key';

    #[Length(max: 5000)]
    public string $secret;
}
