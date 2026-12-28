<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerSessionResourceComponents extends DTO
{
    #[Required]
    public CustomerSessionResourceComponentsResourceActiveEntitlements $active_entitlements;

    #[Required]
    public CustomerSessionResourceComponentsResourceBuyButton $buy_button;

    #[Required]
    public CustomerSessionResourceComponentsResourceCustomerPortal $customer_portal;

    #[Required]
    public CustomerSessionResourceComponentsResourceCustomerSheet $customer_sheet;

    #[Required]
    public CustomerSessionResourceComponentsResourceMobilePaymentElement $mobile_payment_element;

    #[Required]
    public CustomerSessionResourceComponentsResourcePaymentElement $payment_element;

    #[Required]
    public CustomerSessionResourceComponentsResourcePricingTable $pricing_table;
}
