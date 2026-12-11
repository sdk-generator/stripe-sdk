<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Type of email to send to the customer, one of `credit_note` or `none` and the default is `credit_note`.
 *
 * Used by:
 * - V1.CreditNotes.Post.Email_type
 * - V1.CreditNotes.Preview.Get.Query.Email_type
 * - V1.CreditNotes.Preview.Lines.Get.Query.Email_type
 */
enum EmailTypeEnum: string
{
    case CreditNote = 'credit_note';
    case None = 'none';
}
