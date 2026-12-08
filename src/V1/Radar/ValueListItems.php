<?php

declare(strict_types=1);

namespace StripeSDK\V1\Radar;

final class ValueListItems extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/radar/value_list_items [operationId: GetRadarValueListItems] */
    /**
     * List all value list items
     *
     * <p>Returns a list of <code>ValueListItem</code> objects. The objects are sorted in descending order by creation date, with the most recently created object appearing first.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Radar\ValueListItems\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Radar\ValueListItems\Get $query = null): \StripeSDK\Responses\V1\Radar\ValueListItems\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Radar\ValueListItems::class)->get($body, $query);
    }

    /** POST /v1/radar/value_list_items [operationId: PostRadarValueListItems] */
    /**
     * Create a value list item
     *
     * <p>Creates a new <code>ValueListItem</code> object, which is added to the specified parent value list.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Radar\ValueListItems\Post $body): \StripeSDK\DTOs\Radar\ValueListItem|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Radar\ValueListItems::class)->post($body);
    }

    /** DELETE /v1/radar/value_list_items/{item} [operationId: DeleteRadarValueListItemsItem] */
    /**
     * Delete a value list item
     *
     * <p>Deletes a <code>ValueListItem</code> object, removing it from its parent value list.</p>
     */
    public static function deleteByItem(string $item, \StripeSDK\Bodies\Form\V1\Radar\ValueListItems\ByItem\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\DeletedRadar\ValueListItem|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Radar\ValueListItems::class)->deleteByItem($item, $body);
    }

    /** GET /v1/radar/value_list_items/{item} [operationId: GetRadarValueListItemsItem] */
    /**
     * Retrieve a value list item
     *
     * <p>Retrieves a <code>ValueListItem</code> object.</p>
     */
    public static function getByItem(string $item, \StripeSDK\Bodies\Form\V1\Radar\ValueListItems\ByItem\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Radar\ValueListItems\ByItem\Get $query = null): \StripeSDK\DTOs\Radar\ValueListItem|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Radar\ValueListItems::class)->getByItem($item, $body, $query);
    }
}
