<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Token extends DTO
{
    public BankAccount $bank_account;

    public Card $card;

    #[Length(max: 5000), NullableField]
    public ?string $client_ip;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'token';

    #[Required, Length(max: 5000)]
    public string $type;

    #[Required]
    public bool $used;
}
