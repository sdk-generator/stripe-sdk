<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedPlan, Error, Plan};
use \StripeSDK\DTOs\V1\Plans\Post;
use \StripeSDK\DTOs\V1\Plans\ByPlan\Post as Post2;
use \StripeSDK\DTOs\V1\Plans\Get\Response200;
use \StripeSDK\Path\PlanPath;
use \StripeSDK\Query\{ExpandQuery, GetPlansQuery};

final class V1PlansApi extends StripeSDK
{
    public static function get(
        ?GetPlansQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/plans',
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
    ): Plan|Error|null {
        /** @var Plan|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/plans',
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
            responses: [200 => Plan::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByPlan(
        PlanPath $path,
        ?Connector $connector = null,
    ): DeletedPlan|Error|null {
        /** @var DeletedPlan|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/plans/{plan}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedPlan::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPlan(
        PlanPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Plan|Error|null {
        /** @var Plan|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/plans/{plan}',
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
            responses: [200 => Plan::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPlan(
        PlanPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Plan|Error|null {
        /** @var Plan|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/plans/{plan}',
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
            responses: [200 => Plan::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
