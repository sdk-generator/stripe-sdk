<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Tax;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\TaxProductRegistrationsResourceCountryOptions;
use \StripeSDK\Enums\Tax\RegistrationStatus;

final class Registration extends DTO
{
    #[Required]
    public int $active_from;

    #[Required, Length(max: 5000)]
    public string $country;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptions $country_options;

    #[Required]
    public int $created;

    public ?int $expires_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'tax.registration';

    #[Required]
    public RegistrationStatus $status;
}
