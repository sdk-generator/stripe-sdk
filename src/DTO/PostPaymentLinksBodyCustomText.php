<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentLinksBodyCustomText extends DTO
{
    public string|PostPaymentLinksBodyCustomTextAfterSubmitOption1 $after_submit;

    public string|PostPaymentLinksBodyCustomTextShippingAddressOption1 $shipping_address;

    public string|PostPaymentLinksBodyCustomTextSubmitOption1 $submit;

    public string|PostPaymentLinksBodyCustomTextTermsOfServiceAcceptanceOption1 $terms_of_service_acceptance;
}
