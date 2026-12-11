<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Sources.Post.Source_order.ItemsItem.Type
 * - V1.Sources.BySource.Post.Source_order.ItemsItem.Type
 */
enum OrderItemsEnum: string
{
    case Discount = 'discount';
    case Shipping = 'shipping';
    case Sku = 'sku';
    case Tax = 'tax';
}
