<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post;

/**
 * collected_information_params
 *
 * Information about the customer collected within the Checkout Session. Can only be set when updating `embedded_page` or `elements` sessions.
 */
final class CollectedInformationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\CollectedInformation\ShippingDetailsDTO $shipping_details;
}
