<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetPaymentMethodConfigurationsResponse200, PaymentMethodConfiguration, PostPaymentMethodConfigurationsBody,
    PostPaymentMethodConfigurationsConfigurationBody
};
use \StripeSDK\Path\ConfigurationPath;
use \StripeSDK\Query\{ExpandQuery, GetPaymentMethodConfigurationsQuery};

final class V1PaymentMethodConfigurationsApi extends StripeSDK
{
    public static function get(
        ?GetPaymentMethodConfigurationsQuery $query = null,
        ?Connector $connector = null,
    ): GetPaymentMethodConfigurationsResponse200|Error|null {
        /** @var GetPaymentMethodConfigurationsResponse200|Error|null $result */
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
            responses: [200 => GetPaymentMethodConfigurationsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPaymentMethodConfigurationsBody|null $body = null,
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
        PostPaymentMethodConfigurationsConfigurationBody|null $body = null,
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
