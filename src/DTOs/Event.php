<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Event extends DTO
{
    #[Length(max: 5000)]
    public string $account;

    #[Length(max: 5000), NullableField]
    public ?string $api_version;

    #[Length(max: 5000)]
    public string $context;

    #[Required]
    public int $created;

    #[Required]
    public NotificationEventData $data;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'event';

    #[Required]
    public int $pending_webhooks;

    public ?NotificationEventRequest $request;

    #[Required, Length(max: 5000)]
    public string $type;
}
