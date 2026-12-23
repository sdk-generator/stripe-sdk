<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\PersonalizationDesign;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post as Post2;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Get\Response200;
use \StripeSDK\Path\PersonalizationDesignPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingPersonalizationDesignsQuery};

final class V1IssuingPersonalizationDesignsApi extends StripeSDK
{
    public static function get(
        ?GetIssuingPersonalizationDesignsQuery $query = null,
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
        PersonalizationDesignPath $path,
        ?ExpandQuery $query = null,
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
        PersonalizationDesignPath $path,
        Post2|null $body = null,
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
