<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Checkout\Sessions\BySession\Post\{LineItems, ShippingOptions};
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\CollectedInformation;

final class Post extends DTO
{
    public CollectedInformation $collected_information;

    public StringMap $expand;

    public LineItems $line_items;

    public string|stdClass $metadata;

    public ShippingOptions|string $shipping_options;
}
