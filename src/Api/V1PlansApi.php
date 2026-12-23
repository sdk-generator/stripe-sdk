<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{DeletedPlan, Error, GetPlansResponse200, Plan, PostPlansBody, PostPlansPlanBody};
use \StripeSDK\Path\PlanPath;
use \StripeSDK\Query\{ExpandQuery, GetPlansQuery};

final class V1PlansApi extends StripeSDK
{
    public static function get(
        ?GetPlansQuery $query = null,
        ?Connector $connector = null,
    ): GetPlansResponse200|Error|null {
        /** @var GetPlansResponse200|Error|null $result */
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
            responses: [200 => GetPlansResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPlansBody $body,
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
        PostPlansPlanBody|null $body = null,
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
