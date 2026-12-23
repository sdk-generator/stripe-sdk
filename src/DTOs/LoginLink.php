<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class LoginLink extends DTO
{
    #[Required]
    public int $created;

    #[Wire('object')]
    public const string OBJECT = 'login_link';

    #[Required, Length(max: 5000)]
    public string $url;
}
