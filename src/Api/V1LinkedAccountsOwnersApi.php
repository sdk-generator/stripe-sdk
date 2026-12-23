<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetLinkedAccountsAccountOwnersResponse200};
use \StripeSDK\Path\AccountPath;
use \StripeSDK\Query\EndingBeforeExpandLimitOwnershipStartingAfterQuery;

final class V1LinkedAccountsOwnersApi extends StripeSDK
{
    public static function getByAccount(
        AccountPath $path,
        EndingBeforeExpandLimitOwnershipStartingAfterQuery $query,
        ?Connector $connector = null,
    ): GetLinkedAccountsAccountOwnersResponse200|Error|null {
        /** @var GetLinkedAccountsAccountOwnersResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/linked_accounts/{account}/owners',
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
            responses: [200 => GetLinkedAccountsAccountOwnersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
