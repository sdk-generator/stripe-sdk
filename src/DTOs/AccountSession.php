<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class AccountSession extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    #[Required, Length(max: 5000)]
    public string $client_secret;

    #[Required]
    public ConnectEmbeddedAccountSessionCreateComponents $components;

    #[Required]
    public int $expires_at;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'account_session';
}
