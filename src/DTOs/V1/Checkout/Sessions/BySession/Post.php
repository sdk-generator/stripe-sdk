<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCheckoutSessionsSessionBodyLineItems, PostCheckoutSessionsSessionBodyShippingOptions, StringMap
};
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\CollectedInformation;

final class Post extends DTO
{
    public CollectedInformation $collected_information;

    public StringMap $expand;

    public PostCheckoutSessionsSessionBodyLineItems $line_items;

    public string|stdClass $metadata;

    public PostCheckoutSessionsSessionBodyShippingOptions|string $shipping_options;
}
