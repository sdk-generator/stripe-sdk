<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post;

/**
 * order_params
 *
 * Information about the items and shipping associated with the source. Required for transactional credit (for example Klarna) sources before you can charge it.
 */
final class SourceOrderDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\Sources\BySource\Post\SourceOrder\OrderItemsCollection $items;
    public \StripeSDK\DTOs\V1\Sources\BySource\Post\SourceOrder\OrderShippingDTO $shipping;
}
