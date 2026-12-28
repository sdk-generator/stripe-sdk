<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{StringMap, Strings};

final class WebhookEndpoint extends DTO
{
    public ?string $api_version;

    #[Length(max: 5000), NullableField]
    public ?string $application;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public Strings $enabled_events;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'webhook_endpoint';

    #[Length(max: 5000)]
    public string $secret;

    #[Required, Length(max: 5000)]
    public string $status;

    #[Required, Length(max: 5000)]
    public string $url;
}
