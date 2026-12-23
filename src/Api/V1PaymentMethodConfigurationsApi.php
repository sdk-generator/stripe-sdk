<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentMethodConfiguration};
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post as Post2;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Get\Response200;
use \StripeSDK\Path\ConfigurationPath;
use \StripeSDK\Query\{ExpandQuery, GetPaymentMethodConfigurationsQuery};

final class V1PaymentMethodConfigurationsApi extends StripeSDK
{
    public static function get(
        ?GetPaymentMethodConfigurationsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_method_configurations',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethodConfiguration|Error|null {
        /** @var PaymentMethodConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_method_configurations',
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
            responses: [200 => PaymentMethodConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByConfiguration(
        ConfigurationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): PaymentMethodConfiguration|Error|null {
        /** @var PaymentMethodConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_method_configurations/{configuration}',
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
            responses: [200 => PaymentMethodConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByConfiguration(
        ConfigurationPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethodConfiguration|Error|null {
        /** @var PaymentMethodConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_method_configurations/{configuration}',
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
            responses: [200 => PaymentMethodConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
