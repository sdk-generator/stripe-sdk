<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\FinancialConnections;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class AccountOwner extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'financial_connections.account_owner';

    #[Required, Length(max: 5000)]
    public string $ownership;

    #[Length(max: 5000), NullableField]
    public ?string $phone;

    #[Length(max: 5000), NullableField]
    public ?string $raw_address;

    public ?int $refreshed_at;
}
