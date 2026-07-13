<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Web3 Payment Configuration
    |--------------------------------------------------------------------------
    */

    'reown_project_id' => env('REOWN_PROJECT_ID'),
    'usdt_contract_bsc' => env('USDT_CONTRACT_BSC', '0x55d398326f99059fF775485246999027B3197955'),
    'receiver_address' => env('ADMIN_WALLET_ADDRESS'),
    'bsc_rpc_url' => env('BSC_RPC_URL', 'https://bsc-dataseed.binance.org/'),
];
