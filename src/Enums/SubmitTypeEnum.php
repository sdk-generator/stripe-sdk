<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Describes the type of transaction being performed by Checkout in order to customize
 * relevant text on the page, such as the submit button. `submit_type` can only be
 * specified on Checkout Sessions in `payment` mode. If blank or `auto`, `pay` is used.
 *
 * Used by:
 * - checkout.session.Submit_type
 * - payment_link.Submit_type
 * - V1.Checkout.Sessions.Post.Submit_type
 * - V1.PaymentLinks.Post.Submit_type
 * - V1.PaymentLinks.ByPaymentLink.Post.Submit_type
 */
enum SubmitTypeEnum: string
{
    case Auto = 'auto';
    case Book = 'book';
    case Donate = 'donate';
    case Pay = 'pay';
    case Subscribe = 'subscribe';
}
