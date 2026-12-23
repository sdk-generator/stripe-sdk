<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class CustomerSession extends DTO
{
    #[Required, Length(max: 5000)]
    public string $client_secret;

    public CustomerSessionResourceComponents $components;

    #[Required]
    public int $created;

    #[Required]
    public string|Customer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Required]
    public int $expires_at;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'customer_session';
}
