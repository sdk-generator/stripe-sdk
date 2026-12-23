<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\BillingPortal;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{Application, DeletedApplication, PortalBusinessProfile, PortalFeatures, PortalLoginPage};

final class Configuration extends DTO
{
    #[Required]
    public bool $active;

    #[Discriminator('deleted', ['true' => DeletedApplication::class], whenMissing: Application::class)]
    public string|Application|DeletedApplication|null $application;

    #[Required]
    public PortalBusinessProfile $business_profile;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $default_return_url;

    #[Required]
    public PortalFeatures $features;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $is_default;

    #[Required]
    public bool $livemode;

    #[Required]
    public PortalLoginPage $login_page;

    public ?StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Wire('object')]
    public const string OBJECT = 'billing_portal.configuration';

    #[Required]
    public int $updated;
}
