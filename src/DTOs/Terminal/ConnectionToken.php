<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Terminal;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ConnectionToken extends DTO
{
    #[Length(max: 5000)]
    public string $location;

    #[Wire('object')]
    public const string OBJECT = 'terminal.connection_token';

    #[Required, Length(max: 5000)]
    public string $secret;
}
