<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentLinksBodyNameCollection extends DTO
{
    public PostPaymentLinksBodyNameCollectionBusiness $business;

    public PostPaymentLinksBodyNameCollectionIndividual $individual;
}
