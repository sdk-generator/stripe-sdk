<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Issuing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\PersonalizationDesign;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post as ByPersonalizationDesignPost;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Get\Response200;
use \StripeSDK\Path\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign;
use \StripeSDK\Query\V1\Issuing\PersonalizationDesigns\Get;
use \StripeSDK\Query\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Get as ByPersonalizationDesignGet;

final class PersonalizationDesignsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/personalization_designs',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): PersonalizationDesign|Error|null {
        /** @var PersonalizationDesign|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/personalization_designs',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PersonalizationDesign::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPersonalizationDesign(
        ByPersonalizationDesign $path,
        ?ByPersonalizationDesignGet $query = null,
        ?Connector $connector = null,
    ): PersonalizationDesign|Error|null {
        /** @var PersonalizationDesign|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/personalization_designs/{personalization_design}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PersonalizationDesign::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPersonalizationDesign(
        ByPersonalizationDesign $path,
        ByPersonalizationDesignPost|null $body = null,
        ?Connector $connector = null,
    ): PersonalizationDesign|Error|null {
        /** @var PersonalizationDesign|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/personalization_designs/{personalization_design}',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PersonalizationDesign::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
