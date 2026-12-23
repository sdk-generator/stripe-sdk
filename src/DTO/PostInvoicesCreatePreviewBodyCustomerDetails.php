<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesCreatePreviewBodyCustomerDetailsTaxIds;
use \StripeSDK\Enums\TaxExempt2;

final class PostInvoicesCreatePreviewBodyCustomerDetails extends DTO
{
    public string|PostInvoicesCreatePreviewBodyCustomerDetailsAddressOption1 $address;

    public string|PostInvoicesCreatePreviewBodyCustomerDetailsShippingOption1 $shipping;

    public PostInvoicesCreatePreviewBodyCustomerDetailsTax $tax;

    public TaxExempt2 $tax_exempt;

    public PostInvoicesCreatePreviewBodyCustomerDetailsTaxIds $tax_ids;
}
