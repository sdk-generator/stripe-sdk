<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Apps;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\SecretServiceResourceScope;

final class Secret extends DTO
{
    #[Required]
    public int $created;

    public bool $deleted;

    public ?int $expires_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'apps.secret';

    #[Length(max: 5000), NullableField]
    public ?string $payload;

    #[Required]
    public SecretServiceResourceScope $scope;
}
