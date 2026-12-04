<?php

declare(strict_types=1);

namespace GoCardlessSDK;

final class BankDetailsLookups extends \GoCardlessSDK\GoCardlessAPISDK
{
    /** POST /bank_details_lookups [operationId: create_bank_details_lookup] */
    /**
     * Perform a bank details lookup
     *
     * Performs a bank details lookup. As part of the lookup, a modulus check and
     * reachability check are performed.
     *
     * For UK (Bacs) and Eurozone (SEPA) bank accounts, where an account holder name is provided
     * (and an account number, a sort code or an IBAN are already present), we run Payer Name Verification
     * to check that the account holder name matches the bank account details held by the relevant bank.
     * If there is no match, the endpoint will return a 422 - validation error on account_holder_name:
     * "Account holder name does not match bank account details provided".
     *
     * Otherwise, the result is returned in `payer_name_verification_result`:
     *
     * - `full`: the name matches the name held by the bank.
     * - `close`: the name is a close but not exact match. Whether a name counts as close is decided by the payer's bank, so it can vary from bank to bank.
     * - `cannot_perform_verification`: the check was attempted but could not be completed, for example because the bank does not support it or did not respond in time.
     * - `null`: no check was performed, because the scheme does not support Payer Name Verification or no account holder name was provided.
     *
     * _Sandbox:_ Payer Name Verification is simulated in sandbox rather than run against the bank. To trigger each result, use the test bank details from the [testing instructions](https://docs.gocardless.com/docs/developer-resources/scenario-simulators#payer-name-verification) and set `account_holder_name` to `full match`, `close match`, `no match` or `cannot perform verification` (not case sensitive). With any other name, no check is performed.
     *
     * If your request returns an [error](https://docs.gocardless.com/docs/api-reference/responses-and-errors) or the `available_debit_schemes`
     * attribute is an empty array, you will not be able to collect payments from the
     * specified bank account. GoCardless may be able to collect payments from an account
     * even if no `bic` is returned.
     *
     * Bank account details may be supplied using [local details](https://docs.gocardless.com/docs/api-reference/local-bank-details) or an IBAN.
     *
     * _ACH scheme_ For compliance reasons, an extra validation step is done using
     * a third-party provider to make sure the customer's bank account can accept
     * Direct Debit. If a bank account is discovered to be closed or invalid, the
     * customer is requested to adjust the account number/routing number and
     * succeed in this check to continue with the flow.
     *
     * _Note:_ Usage of this endpoint is monitored. If your organisation relies on GoCardless for
     * modulus or reachability checking but not for payment collection, please get in touch.
     */
    public static function post(\GoCardlessSDK\PostParams\BankDetailsLookups $params): \GoCardlessSDK\DTOs\Bank\DetailsLookupSingleResource\Response
    {
        return self::client()->resource(\GoCardlessSDK\Resources\BankDetailsLookups::class)->post($params);
    }
}
