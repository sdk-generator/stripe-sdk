<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    BillingFeedbackOption, Error, GetBillingFeedbackOptionsResponse200, PostBillingFeedbackOptionsBody,
    PostBillingFeedbackOptionsIdBody
};
use \StripeSDK\Path\{IdPath9443ca6a, IdPathb464a5a9};
use \StripeSDK\Query\{ExpandQuery, GetBillingFeedbackOptionsQuery};

final class V1BillingFeedbackOptionsApi extends StripeSDK
{
    public static function get(
        ?GetBillingFeedbackOptionsQuery $query = null,
        ?Connector $connector = null,
    ): GetBillingFeedbackOptionsResponse200|Error|null {
        /** @var GetBillingFeedbackOptionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/feedback_options',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetBillingFeedbackOptionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostBillingFeedbackOptionsBody $body,
        ?Connector $connector = null,
    ): BillingFeedbackOption|Error|null {
        /** @var BillingFeedbackOption|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/feedback_options',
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
            responses: [200 => BillingFeedbackOption::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPath9443ca6a $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BillingFeedbackOption|Error|null {
        /** @var BillingFeedbackOption|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/feedback_options/{id}',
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
            responses: [200 => BillingFeedbackOption::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb464a5a9 $path,
        PostBillingFeedbackOptionsIdBody|null $body = null,
        ?Connector $connector = null,
    ): BillingFeedbackOption|Error|null {
        /** @var BillingFeedbackOption|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/feedback_options/{id}',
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
            responses: [200 => BillingFeedbackOption::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
