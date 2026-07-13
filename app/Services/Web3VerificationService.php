<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Web3VerificationService
{
    protected $rpcUrl;
    protected $usdtContract;
    protected $receiverAddress;

    public function __construct()
    {
        $this->rpcUrl = config('web3.bsc_rpc_url', 'https://bsc-dataseed.binance.org/');
        $this->usdtContract = strtolower(config('web3.usdt_contract_bsc'));
        $this->receiverAddress = strtolower(config('web3.receiver_address'));
    }

    /**
     * Verify a USDT transaction on BSC
     *
     * @param string $txHash Transaction hash
     * @param float $expectedAmount Expected amount in USD/USDT
     * @return array Verification result
     */
    public function verifyTransaction($txHash, $expectedAmount)
    {
        try {
            // Get transaction receipt from BSC
            $receipt = $this->getTransactionReceipt($txHash);

            if (!$receipt) {
                return [
                    'verified' => false,
                    'error' => 'Transaction not found on blockchain'
                ];
            }

            // Check if transaction was successful
            if ($receipt['status'] !== '0x1') {
                return [
                    'verified' => false,
                    'error' => 'Transaction failed on blockchain'
                ];
            }

            // Verify the transaction is to USDT contract
            if (strtolower($receipt['to']) !== $this->usdtContract) {
                return [
                    'verified' => false,
                    'error' => 'Transaction is not to USDT contract'
                ];
            }

            // Parse USDT Transfer event from logs
            $transferData = $this->parseTransferEvent($receipt['logs']);

            if (!$transferData) {
                return [
                    'verified' => false,
                    'error' => 'No USDT transfer event found'
                ];
            }

            // Verify receiver address
            if (strtolower($transferData['to']) !== $this->receiverAddress) {
                return [
                    'verified' => false,
                    'error' => 'Transfer was not sent to admin wallet',
                    'actual_receiver' => $transferData['to']
                ];
            }

            // Verify amount (convert from Wei to USDT - 18 decimals)
            $actualAmount = $this->weiToUsdt($transferData['value']);
            $tolerance = 0.01; // 1 cent tolerance for rounding

            if (abs($actualAmount - $expectedAmount) > $tolerance) {
                return [
                    'verified' => false,
                    'error' => 'Amount mismatch',
                    'expected_amount' => $expectedAmount,
                    'actual_amount' => $actualAmount
                ];
            }

            // All checks passed
            return [
                'verified' => true,
                'from' => $transferData['from'],
                'to' => $transferData['to'],
                'amount' => $actualAmount,
                'block_number' => hexdec($receipt['blockNumber']),
                'tx_hash' => $txHash
            ];

        } catch (\Exception $e) {
            Log::error('Web3 Verification Error: ' . $e->getMessage(), [
                'tx_hash' => $txHash,
                'expected_amount' => $expectedAmount
            ]);

            return [
                'verified' => false,
                'error' => 'Verification service error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get transaction receipt from BSC RPC
     */
    protected function getTransactionReceipt($txHash)
    {
        $response = Http::timeout(30)->post($this->rpcUrl, [
            'jsonrpc' => '2.0',
            'method' => 'eth_getTransactionReceipt',
            'params' => [$txHash],
            'id' => 1
        ]);

        if ($response->successful() && isset($response['result'])) {
            return $response['result'];
        }

        return null;
    }

    /**
     * Parse USDT Transfer event from transaction logs
     * Transfer event signature: Transfer(address indexed from, address indexed to, uint256 value)
     * Topic0: 0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef
     */
    protected function parseTransferEvent($logs)
    {
        $transferTopic = '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef';

        foreach ($logs as $log) {
            // Check if this is a Transfer event from USDT contract
            if (
                isset($log['topics'][0]) &&
                strtolower($log['topics'][0]) === $transferTopic &&
                strtolower($log['address']) === $this->usdtContract
            ) {
                // topics[1] = from (indexed)
                // topics[2] = to (indexed)
                // data = value (uint256)
                
                return [
                    'from' => '0x' . substr($log['topics'][1], 26), // Remove padding
                    'to' => '0x' . substr($log['topics'][2], 26),   // Remove padding
                    'value' => $log['data'] // Wei amount as hex
                ];
            }
        }

        return null;
    }

    /**
     * Convert Wei to USDT (18 decimals)
     */
    protected function weiToUsdt($weiHex)
    {
        // Convert hex to decimal
        $wei = hexdec($weiHex);
        
        // USDT has 18 decimals
        return $wei / 1e18;
    }
}
