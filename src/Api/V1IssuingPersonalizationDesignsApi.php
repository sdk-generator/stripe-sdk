<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetIssuingPersonalizationDesignsResponse200, IssuingPersonalizationDesign,
    PostIssuingPersonalizationDesignsBody, PostIssuingPersonalizationDesignsPersonalizationDesignBody
};
use \StripeSDK\Path\PersonalizationDesignPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingPersonalizationDesignsQuery};

final class V1IssuingPersonalizationDesignsApi extends StripeSDK
{
    public static function get(
        ?GetIssuingPersonalizationDesignsQuery $query = null,
        ?Connector $connector = null,
    ): GetIssuingPersonalizationDesignsResponse200|Error|null {
        /** @var GetIssuingPersonalizationDesignsResponse200|Error|null $result */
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
            responses: [200 => GetIssuingPersonalizationDesignsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostIssuingPersonalizationDesignsBody $body,
        ?Connector $connector = null,
    ): IssuingPersonalizationDesign|Error|null {
        /** @var IssuingPersonalizationDesign|Error|null $result */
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
            responses: [200 => IssuingPersonalizationDesign::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPersonalizationDesign(
        PersonalizationDesignPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingPersonalizationDesign|Error|null {
        /** @var IssuingPersonalizationDesign|Error|null $result */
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
            responses: [200 => IssuingPersonalizationDesign::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPersonalizationDesign(
        PersonalizationDesignPath $path,
        PostIssuingPersonalizationDesignsPersonalizationDesignBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingPersonalizationDesign|Error|null {
        /** @var IssuingPersonalizationDesign|Error|null $result */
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
            responses: [200 => IssuingPersonalizationDesign::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
