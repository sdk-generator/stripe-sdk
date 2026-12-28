<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Sigma;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Sigma\SigmaApiQuery;
use \StripeSDK\DTOs\V1\Sigma\SavedQueries\ById\Post;
use \StripeSDK\Path\V1\Sigma\SavedQueries\ById;

final class SavedQueriesApi extends StripeSDK
{
    public static function postById(
        ById $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): SigmaApiQuery|Error|null {
        /** @var SigmaApiQuery|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/sigma/saved_queries/{id}',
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
            responses: [200 => SigmaApiQuery::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
