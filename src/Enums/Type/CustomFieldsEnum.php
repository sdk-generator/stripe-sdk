<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the field.
 *
 * Used by:
 * - payment_links_resource_custom_fields.Type
 * - payment_pages_checkout_session_custom_fields.Type
 * - V1.Checkout.Sessions.Post.Custom_fieldsItem.Type
 * - V1.PaymentLinks.Post.Custom_fieldsItem.Type
 * - V1.PaymentLinks.ByPaymentLink.Post.Custom_fieldsItem.Type
 */
enum CustomFieldsEnum: string
{
    case Dropdown = 'dropdown';
    case Numeric = 'numeric';
    case Text = 'text';
}
