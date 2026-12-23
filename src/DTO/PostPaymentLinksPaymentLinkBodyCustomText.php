<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyCustomText extends DTO
{
    public string|PostPaymentLinksPaymentLinkBodyCustomTextAfterSubmitOption1 $after_submit;

    public string|PostPaymentLinksPaymentLinkBodyCustomTextShippingAddressOption1 $shipping_address;

    public string|PostPaymentLinksPaymentLinkBodyCustomTextSubmitOption1 $submit;

    public string|PostPaymentLinksPaymentLinkBodyCustomTextTermsOfServiceAcceptanceOption1 $terms_of_service_acceptance;
}
