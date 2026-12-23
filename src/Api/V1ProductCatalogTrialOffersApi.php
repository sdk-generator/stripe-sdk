<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\ProductCatalog\TrialOffer;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\ById\Post as Post2;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Get\Response200;
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetProductCatalogTrialOffersQuery};

final class V1ProductCatalogTrialOffersApi extends StripeSDK
{
    public static function get(
        ?GetProductCatalogTrialOffersQuery $query = null,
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
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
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
        IdPathb7a765a9 $path,
        Post2|null $body = null,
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
