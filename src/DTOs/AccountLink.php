<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class AccountLink extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public int $expires_at;

    #[Wire('object')]
    public const string OBJECT = 'account_link';

    #[Required, Length(max: 5000)]
    public string $url;
}
