<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FinancialConnectionsAccount, PostLinkedAccountsAccountRefreshBody};
use \StripeSDK\Path\AccountPath;

final class V1LinkedAccountsRefreshApi extends StripeSDK
{
    public static function postByAccount(
        AccountPath $path,
        PostLinkedAccountsAccountRefreshBody $body,
        ?Connector $connector = null,
    ): FinancialConnectionsAccount|Error|null {
        /** @var FinancialConnectionsAccount|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/linked_accounts/{account}/refresh',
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
            responses: [200 => FinancialConnectionsAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
