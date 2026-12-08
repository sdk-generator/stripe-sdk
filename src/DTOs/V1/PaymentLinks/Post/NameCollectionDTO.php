<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

/**
 * name_collection_params
 *
 * Controls settings applied for collecting the customer's name.
 */
final class NameCollectionDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\NameCollection\CollectionBusinessDTO $business;
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\NameCollection\CollectionIndividualDTO $individual;
}
