<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FinancialConnectionsAccount, PostLinkedAccountsAccountDisconnectBody};
use \StripeSDK\Path\AccountPath;

final class V1LinkedAccountsDisconnectApi extends StripeSDK
{
    public static function postByAccount(
        AccountPath $path,
        PostLinkedAccountsAccountDisconnectBody|null $body = null,
        ?Connector $connector = null,
    ): FinancialConnectionsAccount|Error|null {
        /** @var FinancialConnectionsAccount|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/linked_accounts/{account}/disconnect',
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
