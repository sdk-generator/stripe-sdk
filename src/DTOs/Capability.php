<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CapabilityStatus;

final class Capability extends DTO
{
    #[Required]
    public string|Account $account;

    public AccountCapabilityFutureRequirements $future_requirements;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'capability';

    #[Required]
    public bool $requested;

    public ?int $requested_at;

    public AccountCapabilityRequirements $requirements;

    #[Required]
    public CapabilityStatus $status;
}
