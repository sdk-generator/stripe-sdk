<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\WebhookEndpoints;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\WebhookEndpoints\Post\EnabledEvents;
use \StripeSDK\Enums\V1\WebhookEndpoints\PostApiVersion;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public PostApiVersion $api_version;

    public bool $connect;

    public string $description;

    #[Required]
    public EnabledEvents $enabled_events;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Required]
    public string $url;
}
