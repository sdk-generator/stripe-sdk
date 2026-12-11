<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The status of the Canadian pre-authorized debits payments capability of the account, or whether the account can directly process Canadian pre-authorized debits charges.
 *
 * Used by:
 * - account_capabilities.Acss_debit_payments
 * - account_capabilities.Affirm_payments
 * - account_capabilities.Afterpay_clearpay_payments
 * - account_capabilities.Alma_payments
 * - account_capabilities.Amazon_pay_payments
 * - account_capabilities.App_distribution
 * - account_capabilities.Au_becs_debit_payments
 * - account_capabilities.Bacs_debit_payments
 * - account_capabilities.Bancontact_payments
 * - account_capabilities.Bank_transfer_payments
 * - account_capabilities.Billie_payments
 * - account_capabilities.Bizum_payments
 * - and 58 more
 */
enum AcssDebitPaymentsEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
