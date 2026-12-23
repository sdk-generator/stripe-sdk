<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTreasuryFinancialAccountsFinancialAccountCloseBody, TreasuryFinancialAccount};
use \StripeSDK\Path\FinancialAccountPath;

final class V1TreasuryFinancialAccountsCloseApi extends StripeSDK
{
    public static function postByFinancialAccount(
        FinancialAccountPath $path,
        PostTreasuryFinancialAccountsFinancialAccountCloseBody|null $body = null,
        ?Connector $connector = null,
    ): TreasuryFinancialAccount|Error|null {
        /** @var TreasuryFinancialAccount|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/financial_accounts/{financial_account}/close',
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
            responses: [200 => TreasuryFinancialAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
