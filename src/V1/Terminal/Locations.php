<?php

declare(strict_types=1);

namespace StripeSDK\V1\Terminal;

final class Locations extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/terminal/locations [operationId: GetTerminalLocations] */
    /**
     * List all Locations
     *
     * <p>Returns a list of <code>Location</code> objects.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Terminal\Locations\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Terminal\Locations\Get $query = null): \StripeSDK\Responses\V1\Terminal\Locations\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Locations::class)->get($body, $query);
    }

    /** POST /v1/terminal/locations [operationId: PostTerminalLocations] */
    /**
     * Create a Location
     *
     * <p>Creates a new <code>Location</code> object.
     * For further details, including which address fields are required in each country, see the <a href="/docs/terminal/fleet/locations">Manage locations</a> guide.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Terminal\Locations\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Terminal\Location|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Locations::class)->post($body);
    }

    /** DELETE /v1/terminal/locations/{location} [operationId: DeleteTerminalLocationsLocation] */
    /**
     * Delete a Location
     *
     * <p>Deletes a <code>Location</code> object.</p>
     */
    public static function deleteByLocation(string $location, \StripeSDK\Bodies\Form\V1\Terminal\Locations\ByLocation\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\DeletedTerminal\Location|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Locations::class)->deleteByLocation($location, $body);
    }

    /** GET /v1/terminal/locations/{location} [operationId: GetTerminalLocationsLocation] */
    /**
     * Retrieve a Location
     *
     * <p>Retrieves a <code>Location</code> object.</p>
     */
    public static function getByLocation(string $location, \StripeSDK\Bodies\Form\V1\Terminal\Locations\ByLocation\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Terminal\Locations\ByLocation\Get $query = null): \StripeSDK\Responses\V1\Terminal\Locations\ByLocation\GetStatus200\ByLocationGetStatus200Response|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Locations::class)->getByLocation($location, $body, $query);
    }

    /** POST /v1/terminal/locations/{location} [operationId: PostTerminalLocationsLocation] */
    /**
     * Update a Location
     *
     * <p>Updates a <code>Location</code> object by setting the values of the parameters passed. Any parameters not provided will be left unchanged.</p>
     */
    public static function postByLocation(string $location, \StripeSDK\Bodies\Form\V1\Terminal\Locations\ByLocation\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\Responses\V1\Terminal\Locations\ByLocation\PostStatus200\ByLocationPostStatus200Response|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Locations::class)->postByLocation($location, $body);
    }
}
