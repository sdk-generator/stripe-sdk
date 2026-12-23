<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Mandate};
use \StripeSDK\Query\ExpandQuery;

final class V1MandatesApi extends StripeSDK
{
    public static function getByMandate(
        string $mandate,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Mandate|Error|null {
        /** @var Mandate|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/mandates/{mandate}',
            path: new UriParams(['mandate' => $mandate]),
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Mandate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
