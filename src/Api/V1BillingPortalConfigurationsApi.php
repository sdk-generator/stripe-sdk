<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\BillingPortal\Configuration;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post as Post2;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Get\Response200;
use \StripeSDK\Path\ConfigurationPath;
use \StripeSDK\Query\{ExpandQuery, GetBillingPortalConfigurationsQuery};

final class V1BillingPortalConfigurationsApi extends StripeSDK
{
    public static function get(
        ?GetBillingPortalConfigurationsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Configuration|Error|null {
        /** @var Configuration|Error|null $result */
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
            responses: [200 => Configuration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByConfiguration(
        ConfigurationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Configuration|Error|null {
        /** @var Configuration|Error|null $result */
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
            responses: [200 => Configuration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByConfiguration(
        ConfigurationPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Configuration|Error|null {
        /** @var Configuration|Error|null $result */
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
            responses: [200 => Configuration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
