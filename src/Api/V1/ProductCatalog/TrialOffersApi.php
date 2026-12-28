<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\ProductCatalog;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\ProductCatalog\TrialOffer;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\ById\Post as ByIdPost;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Get\Response200;
use \StripeSDK\Path\V1\ProductCatalog\TrialOffers\ById;
use \StripeSDK\Query\V1\ProductCatalog\TrialOffers\Get;
use \StripeSDK\Query\V1\ProductCatalog\TrialOffers\ById\Get as ByIdGet;

final class TrialOffersApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/product_catalog/trial_offers',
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
    ): TrialOffer|Error|null {
        /** @var TrialOffer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/product_catalog/trial_offers',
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
            responses: [200 => TrialOffer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): TrialOffer|Error|null {
        /** @var TrialOffer|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/product_catalog/trial_offers/{id}',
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
            responses: [200 => TrialOffer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        ById $path,
        ByIdPost|null $body = null,
        ?Connector $connector = null,
    ): TrialOffer|Error|null {
        /** @var TrialOffer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/product_catalog/trial_offers/{id}',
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
            responses: [200 => TrialOffer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
