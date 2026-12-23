<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, TaxAssociation};
use \StripeSDK\Query\GetTaxAssociationsFindQuery;

final class V1TaxAssociationsFindApi extends StripeSDK
{
    public static function get(
        GetTaxAssociationsFindQuery $query,
        ?Connector $connector = null,
    ): TaxAssociation|Error|null {
        /** @var TaxAssociation|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/associations/find',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TaxAssociation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
