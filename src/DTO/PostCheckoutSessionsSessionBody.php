<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCheckoutSessionsSessionBodyLineItems, PostCheckoutSessionsSessionBodyShippingOptions, StringMap
};

final class PostCheckoutSessionsSessionBody extends DTO
{
    public PostCheckoutSessionsSessionBodyCollectedInformation $collected_information;

    public StringMap $expand;

    public PostCheckoutSessionsSessionBodyLineItems $line_items;

    public string|stdClass $metadata;

    public PostCheckoutSessionsSessionBodyShippingOptions|string $shipping_options;
}
