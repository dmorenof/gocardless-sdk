<?php

declare(strict_types=1);

namespace GoCardlessSDK\Resources\BillingRequests\ByBillingRequestId\Actions;

final class CollectBankAccount extends \GoCardlessSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/billing_requests/{billing_request_id}/actions/collect_bank_account',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'errors' => [
            400 => '\\GoCardlessSDK\\Responses\\Errors\\Status400Response',
            401 => '\\GoCardlessSDK\\Responses\\Errors\\Status401Response',
            404 => '\\GoCardlessSDK\\Responses\\Errors\\Status404Response',
            422 => '\\GoCardlessSDK\\Responses\\Errors\\Status422Response',
            500 => '\\GoCardlessSDK\\Responses\\Errors\\Status500Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status400Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status401Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
            ],
            422 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status422Response',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status500Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\GoCardlessSDK\\DTOs\\BillingRequest\\SingleResource\\Response',
        'requestBody' => [
            'type' => '\\GoCardlessSDK\\Requests\\BillingRequests\\ByBillingRequestId\\Actions\\CollectBankAccount\\Post',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Collect bank account details
     *
     * If the billing request has a pending
     * <code>collect_bank_account</code> action, this endpoint can be
     * used to collect the details in order to complete it.
     *
     * The endpoint takes the same payload as Customer Bank Accounts, but check
     * the bank account is valid for the billing request scheme before creating
     * and attaching it.
     *
     * If the scheme is PayTo and the pay_id is available, this can be included in the payload along with the
     * country_code.
     *
     * _ACH scheme_ For compliance reasons, an extra validation step is done using
     * a third-party provider to make sure the customer's bank account can accept
     * Direct Debit. If a bank account is discovered to be closed or invalid, the
     * customer is requested to adjust the account number/routing number and
     * succeed in this check to continue with the flow.
     *
     * _BACS and SEPA schemes_ [Payer Name Verification](https://hub.gocardless.com/s/article/Introduction-to-Payer-Name-Verification?language=en_GB)
     * checks that the account holder name matches the bank account number/IBAN held by the relevant bank.
     *
     * - Bacs (UK): enabled by default. To opt out, contact support or your account manager.
     * - SEPA (Eurozone): not enabled by default. To turn it on, contact support or your account manager. Until then, the check runs in the background and never affects the request.
     *
     * If there is no match, the endpoint will return a 422 - validation error on account_holder_name:
     * "Account holder name does not match bank account details provided". A close match, or a check that cannot be completed, does not block the request. Whether a name counts as a close match is decided by the payer's bank, so it can vary from bank to bank.
     *
     * Where a check was performed during the request, the result is returned in `payer_name_verification_result` on `resources.customer_bank_account`, as `full`, `close` or `cannot_perform_verification`. The field is omitted if no check was performed.
     *
     * _Sandbox:_ Payer Name Verification is simulated in sandbox rather than run against the bank. To trigger each result, use the test bank details from the [testing instructions](https://docs.gocardless.com/docs/developer-resources/scenario-simulators#payer-name-verification) and set `account_holder_name` to `full match`, `close match`, `no match` or `cannot perform verification` (not case sensitive). With any other name, no check is performed.
     */
    public function post(string $billing_request_id, \GoCardlessSDK\PostParams\BillingRequests\ByBillingRequestId\Actions\CollectBankAccount $params): \GoCardlessSDK\DTOs\BillingRequest\SingleResource\Response
    {
        /** @var \GoCardlessSDK\DTOs\BillingRequest\SingleResource\Response $result */
        $result = $this->executeArguments(self::operation(self::POST), path: ['billing_request_id' => $billing_request_id], parameters: $params);
        return $result;
    }
}
