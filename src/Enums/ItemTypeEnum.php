<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of items in the value list. One of `card_fingerprint`, `card_bin`, `crypto_fingerprint`, `email`, `ip_address`, `country`, `string`, `case_sensitive_string`, `customer_id`, `account`, `sepa_debit_fingerprint`, or `us_bank_account_fingerprint`.
 *
 * Used by:
 * - radar.value_list.Item_type
 * - V1.Radar.ValueLists.Post.Item_type
 */
enum ItemTypeEnum: string
{
    case Account = 'account';
    case CardBin = 'card_bin';
    case CardFingerprint = 'card_fingerprint';
    case CaseSensitiveString = 'case_sensitive_string';
    case Country = 'country';
    case CryptoFingerprint = 'crypto_fingerprint';
    case CustomerId = 'customer_id';
    case Email = 'email';
    case IpAddress = 'ip_address';
    case SepaDebitFingerprint = 'sepa_debit_fingerprint';
    case String_ = 'string';
    case UsBankAccountFingerprint = 'us_bank_account_fingerprint';
}
