<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Apps\Secret;
use \StripeSDK\Query\GetAppsSecretsFindQuery;

final class V1AppsSecretsFindApi extends StripeSDK
{
    public static function get(
        GetAppsSecretsFindQuery $query,
        ?Connector $connector = null,
    ): Secret|Error|null {
        /** @var Secret|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/apps/secrets/find',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Secret::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
