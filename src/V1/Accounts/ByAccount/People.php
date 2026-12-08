<?php

declare(strict_types=1);

namespace StripeSDK\V1\Accounts\ByAccount;

final class People extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/accounts/{account}/people [operationId: GetAccountsAccountPeople] */
    /**
     * List all persons
     *
     * <p>Returns a list of people associated with the account’s legal entity. The people are returned sorted by creation date, with the most recent people appearing first.</p>
     */
    public static function get(string $account, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\People\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Accounts\ByAccount\People\Get $query = null): \StripeSDK\Responses\V1\Accounts\ByAccount\People\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\People::class)->get($account, $body, $query);
    }

    /** POST /v1/accounts/{account}/people [operationId: PostAccountsAccountPeople] */
    /**
     * Create a person
     *
     * <p>Creates a new person.</p>
     */
    public static function post(string $account, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\People\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Person|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\People::class)->post($account, $body);
    }

    /** DELETE /v1/accounts/{account}/people/{person} [operationId: DeleteAccountsAccountPeoplePerson] */
    /**
     * Delete a person
     *
     * <p>Deletes an existing person’s relationship to the account’s legal entity. Any person with a relationship for an account can be deleted through the API, except if the person is the <code>representative</code>. If your integration is using the <code>executive</code> parameter, you cannot delete the only verified <code>executive</code> on file.</p>
     */
    public static function deleteByPerson(\StripeSDK\PathParams\V1\Accounts\ByAccount\People\ByPerson $identifier, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\People\ByPerson\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Deleted\Person|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\People::class)->deleteByPerson($identifier, $body);
    }

    /** GET /v1/accounts/{account}/people/{person} [operationId: GetAccountsAccountPeoplePerson] */
    /**
     * Retrieve a person
     *
     * <p>Retrieves an existing person.</p>
     */
    public static function getByPerson(\StripeSDK\PathParams\V1\Accounts\ByAccount\People\ByPerson $identifier, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\People\ByPerson\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Accounts\ByAccount\People\ByPerson\Get $query = null): \StripeSDK\DTOs\Person|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\People::class)->getByPerson($identifier, $body, $query);
    }

    /** POST /v1/accounts/{account}/people/{person} [operationId: PostAccountsAccountPeoplePerson] */
    /**
     * Update a person
     *
     * <p>Updates an existing person.</p>
     */
    public static function postByPerson(\StripeSDK\PathParams\V1\Accounts\ByAccount\People\ByPerson $identifier, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\People\ByPerson\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Person|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\People::class)->postByPerson($identifier, $body);
    }
}
