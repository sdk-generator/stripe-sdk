<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    BillingPortalConfiguration, Error, GetBillingPortalConfigurationsResponse200, PostBillingPortalConfigurationsBody,
    PostBillingPortalConfigurationsConfigurationBody
};
use \StripeSDK\Path\ConfigurationPath;
use \StripeSDK\Query\{ExpandQuery, GetBillingPortalConfigurationsQuery};

final class V1BillingPortalConfigurationsApi extends StripeSDK
{
    public static function get(
        ?GetBillingPortalConfigurationsQuery $query = null,
        ?Connector $connector = null,
    ): GetBillingPortalConfigurationsResponse200|Error|null {
        /** @var GetBillingPortalConfigurationsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing_portal/configurations',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetBillingPortalConfigurationsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostBillingPortalConfigurationsBody $body,
        ?Connector $connector = null,
    ): BillingPortalConfiguration|Error|null {
        /** @var BillingPortalConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing_portal/configurations',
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
            responses: [200 => BillingPortalConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByConfiguration(
        ConfigurationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BillingPortalConfiguration|Error|null {
        /** @var BillingPortalConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing_portal/configurations/{configuration}',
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
            responses: [200 => BillingPortalConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByConfiguration(
        ConfigurationPath $path,
        PostBillingPortalConfigurationsConfigurationBody|null $body = null,
        ?Connector $connector = null,
    ): BillingPortalConfiguration|Error|null {
        /** @var BillingPortalConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing_portal/configurations/{configuration}',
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
            responses: [200 => BillingPortalConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
