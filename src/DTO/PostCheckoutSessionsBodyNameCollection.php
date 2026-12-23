<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodyNameCollection extends DTO
{
    public PostCheckoutSessionsBodyNameCollectionBusiness $business;

    public PostCheckoutSessionsBodyNameCollectionIndividual $individual;
}
