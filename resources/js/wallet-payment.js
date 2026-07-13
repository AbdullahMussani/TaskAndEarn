import { createAppKit } from '@reown/appkit';
import { WagmiAdapter } from '@reown/appkit-adapter-wagmi';
import { bsc } from '@reown/appkit/networks';
import { waitForTransactionReceipt, sendTransaction } from '@wagmi/core';
import Toastify from 'toastify-js';

class WalletPayment {
    constructor(config, type = 'activation') {
        this.config = config;
        this.type = type; // 'activation' or 'plan'
        this.userAddress = null;
        this.modal = null;
        this.wagmiAdapter = null;
        this.isProcessing = false;
        this.currentPlanData = null;
        
        if (this.type === 'activation') {
            this.initializeActivationElements();
        }
        
        this.initialize();

        // Store instance globally
        if (this.type === 'activation') {
            window.walletPaymentInstance = this;
        } else {
            window.planWalletPaymentInstance = this;
        }
    }
   
    initializeActivationElements() {
        this.connectBtn = document.getElementById('connectWalletBtn');
        this.activateBtn = document.getElementById('activateAccountBtn');
        this.disconnectBtn = document.getElementById('disconnectWalletBtn');
        this.walletStatus = document.getElementById('walletStatus');
        this.walletAddressEl = document.getElementById('walletAddress');
        this.activateBtnText = document.getElementById('activateBtnText');
    }

    async initialize() {
        try {
            console.log(`🚀 Initializing Reown AppKit for ${this.type}...`);
            
            // Create Wagmi Adapter
            this.wagmiAdapter = new WagmiAdapter({
                networks: [bsc],
                projectId: this.config.projectId
            });

            // Create AppKit instance
            this.modal = createAppKit({
                adapters: [this.wagmiAdapter],
                networks: [bsc],
                projectId: this.config.projectId,
                defaultNetwork: bsc,
                metadata: {
                    name: this.type === 'activation' ? 'Binano' : 'Binano Plans',
                    description: this.type === 'activation' ? 'Activate your account with USDT payment' : 'Purchase plans with USDT payment',
                    url: window.location.origin,
                    icons: [this.config.appIcon || 'http://192.168.18.149:8000/assets/images/Binano-favi.png']
                },
                themeMode: 'dark',
                themeVariables: {
                    '--w3m-accent': '#FDBB2D',
                    '--w3m-color-mix': '#1a1a1a',
                    '--w3m-color-mix-strength': 40
                },
                featuredWalletIds: [
                    'c57ca95b47569778a828d19178114f4db188b89b763c899ba0be274e97267d96', // MetaMask
                    '4622a2b2d6af1c9844944291e5e7351a6aa24cd7b23099efac1b2fd875da31a0', // Trust Wallet
                ],
                features: {
                    analytics: true,
                    email: false,
                    socials: false,
                    onramp: false,
                    swaps: false,
                    buy: false,
                    fund: false,
                    receive: false
                },
                enableAccountView: false,
                enableNetworkView: false,
                enableExplorer: false
            });

            console.log('✅ AppKit initialized');
            
            // Hide unwanted modal options
            setTimeout(() => this.hideUnwantedModalOptions(), 500);

            // Subscribe to account changes
            this.modal.subscribeAccount((account) => {
                console.log('👤 Account changed:', account);

                const wasConnected = !!this.userAddress;

                if (account.address && account.isConnected) {
                    this.userAddress = account.address;
                    
                    if (this.type === 'activation') {
                        this.updateUIForConnectedWallet();
                    }

                    if (!wasConnected) {
                        this.saveWalletAddress(account.address);
                        this.showToast('Wallet connected successfully!', 'success');
                    }
                } else {
                    const wasPreviouslyConnected = !!this.userAddress;
                    this.userAddress = null;
                    
                    if (this.type === 'activation') {
                        this.updateUIForDisconnectedWallet();
                    }

                    if (wasPreviouslyConnected) {
                        this.showToast('Wallet disconnected', 'info');
                    }
                }
            });

            // Subscribe to modal events
            this.modal.subscribeEvents((event) => {
                const eventType = event?.data?.event;
                console.log('📡 AppKit Event:', eventType);

                if (eventType === 'MODAL_OPEN') {
                    setTimeout(() => this.hideUnwantedModalOptions(), 500);
                }
            });

            // Attach event listeners for activation type
            if (this.type === 'activation') {
                this.attachActivationEventListeners();
            }

        } catch (error) {
            console.error('❌ AppKit initialization error:', error);
            this.showToast('Failed to initialize wallet connector. Please refresh.', 'error');
        }
    }

    /**
     * Save wallet address to user's account in database
     * Works for both activation page and standalone wallet connect page
     */
    async saveWalletAddress(address) {
        try {
            console.log('💾 Saving wallet address to database...');
            
            // Determine which endpoint to use based on page type
            const saveUrl = this.type === 'wallet-connect' 
                ? '/user/wallet-connect/save' 
                : '/payments/save-wallet';
            
            const response = await fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.config.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    wallet_address: address.toLowerCase()
                })
            });

            const data = await response.json();

            if (data.success) {
                console.log('✅ Wallet address saved successfully');
                
                // Dispatch custom event for wallet connect page
                if (this.type === 'wallet-connect') {
                    window.dispatchEvent(new CustomEvent('walletConnected', {
                        detail: { address: address.toLowerCase() }
                    }));
                }
            } else {
                console.warn('⚠️ Failed to save wallet address:', data.message);
            }
        } catch (error) {
            console.error('❌ Error saving wallet address:', error);
        }
    }

    attachActivationEventListeners() {
        if (this.connectBtn) {
            this.connectBtn.addEventListener('click', async () => {
                try {
                    console.log('🔗 Connect button clicked');
                    if (!this.modal) {
                        this.showToast('Initializing wallet connector...', 'info');
                        await this.initialize();
                        await new Promise(resolve => setTimeout(resolve, 500));
                    }
                    
                    await this.modal.open({ view: 'Connect' });
                } catch (error) {
                    console.error('❌ Error opening modal:', error);
                    this.showToast('Failed to open wallet selector. Please try again.', 'error');
                }
            });
        }

        if (this.disconnectBtn) {
            this.disconnectBtn.addEventListener('click', async () => {
                try {
                    console.log('🔌 Disconnect button clicked');
                    
                    if (this.modal) {
                        // First disconnect from Reown AppKit
                        await this.modal.disconnect();
                        this.userAddress = null;
                        
                        // Then clear from database
                        const cleared = await this.clearWalletFromDatabase();
                        
                        this.updateUIForDisconnectedWallet();
                        
                        if (cleared) {
                            this.showToast('Wallet disconnected and cleared from account', 'success');
                        } else {
                            this.showToast('Wallet disconnected but may need manual clearing', 'warning');
                        }
                        
                        // Dispatch disconnect event
                        if (this.type === 'wallet-connect') {
                            window.dispatchEvent(new CustomEvent('walletDisconnected'));
                        }
                    }
                } catch (error) {
                    console.error('❌ Error disconnecting wallet:', error);
                    this.showToast('Failed to disconnect wallet', 'error');
                }
            });
        }

        if (this.activateBtn) {
            this.activateBtn.addEventListener('click', async () => {
                await this.handleActivation();
            });
        }
    }

    async handleActivation() {
        if (this.isProcessing) {
            this.showToast('Transaction already in progress...', 'warning');
            return;
        }

        if (!this.userAddress) {
            this.showToast('Please connect your wallet first', 'error');
            return;
        }

        this.isProcessing = true;
        this.setButtonLoading(true, 'activation');

        try {
            console.log('💳 Starting activation payment transaction...');

            // Prepare USDT transfer data
            const transferData = this.encodeTransferData(
                this.config.receiverAddress,
                this.config.paymentAmount
            );

            // Send transaction using Wagmi
            const txHash = await sendTransaction(this.wagmiAdapter.wagmiConfig, {
                to: this.config.usdtContract,
                data: transferData,
                value: '0x0',
            });

            console.log('📤 Transaction sent:', txHash);
            this.showToast('Transaction submitted! Waiting for confirmation...', 'info');

            // Wait for transaction confirmation
            const receipt = await waitForTransactionReceipt(this.wagmiAdapter.wagmiConfig, {
                hash: txHash,
                confirmations: 1,
            });

            console.log('✅ Transaction confirmed:', receipt);

            if (receipt.status === 'success') {
                await this.verifyAndActivate(txHash);
            } else {
                throw new Error('Transaction failed on blockchain');
            }

        } catch (error) {
            console.error('❌ Payment error:', error);
            
            if (error.message.includes('User rejected')) {
                this.showToast('Transaction cancelled by user', 'warning');
            } else if (error.message.includes('insufficient funds')) {
                this.showToast('Insufficient funds in wallet', 'error');
            } else {
                this.showToast(error.message || 'Payment failed. Please try again.', 'error');
            }
        } finally {
            this.isProcessing = false;
            this.setButtonLoading(false, 'activation');
        }
    }

    async handlePlanPayment(planData) {
        if (this.isProcessing) {
            this.showToast('Transaction already in progress...', 'warning');
            return;
        }

        this.currentPlanData = planData;

        // Check if wallet is connected
        if (!this.userAddress) {
            this.showToast('Connecting wallet...', 'info');
            try {
                await this.modal.open({ view: 'Connect' });
                
                // Wait for connection
                await new Promise((resolve, reject) => {
                    const checkInterval = setInterval(() => {
                        if (this.userAddress) {
                            clearInterval(checkInterval);
                            resolve();
                        }
                    }, 500);

                    // Timeout after 30 seconds
                    setTimeout(() => {
                        clearInterval(checkInterval);
                        if (!this.userAddress) {
                            reject(new Error('Wallet connection timeout'));
                        }
                    }, 30000);
                });
            } catch (error) {
                this.showToast('Please connect your wallet first', 'error');
                return;
            }
        }

        this.isProcessing = true;
        this.setButtonLoading(true, 'plan');

        try {
            console.log('💳 Starting plan payment transaction...', planData);

            // Prepare USDT transfer data
            const transferData = this.encodeTransferData(
                this.config.receiverAddress,
                planData.paymentAmountWei
            );

            // Send transaction using Wagmi
            const txHash = await sendTransaction(this.wagmiAdapter.wagmiConfig, {
                to: this.config.usdtContract,
                data: transferData,
                value: '0x0',
            });

            console.log('📤 Transaction sent:', txHash);
            this.showToast('Transaction submitted! Waiting for confirmation...', 'info');

            // Wait for transaction confirmation
            const receipt = await waitForTransactionReceipt(this.wagmiAdapter.wagmiConfig, {
                hash: txHash,
                confirmations: 1,
            });

            console.log('✅ Transaction confirmed:', receipt);

            if (receipt.status === 'success') {
                await this.verifyAndSavePlan(txHash, planData);
            } else {
                throw new Error('Transaction failed on blockchain');
            }

        } catch (error) {
            console.error('❌ Plan payment error:', error);
            
            if (error.message.includes('User rejected')) {
                this.showToast('Transaction cancelled by user', 'warning');
            } else if (error.message.includes('insufficient funds')) {
                this.showToast('Insufficient funds in wallet', 'error');
            } else {
                this.showToast(error.message || 'Payment failed. Please try again.', 'error');
            }
        } finally {
            this.isProcessing = false;
            this.setButtonLoading(false, 'plan');
        }
    }

    async verifyAndActivate(txHash) {
        try {
            console.log('🔍 Verifying transaction with backend...');
            
            const response = await fetch(this.config.paymentStoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.config.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    transaction_hash: txHash,
                    wallet_address: this.userAddress,
                    amount: parseFloat(this.config.paymentAmount) / 1e18,
                    currency: 'USDT',
                    network: 'BSC',
                }),
            });

            const result = await response.json();

            if (response.ok && result.success) {
                console.log('✅ Account activated successfully');
                this.showToast('🎉 Account activated successfully!', 'success');
                
                if (result.explorer_url) {
                    setTimeout(() => {
                        this.showToast(`View transaction: ${result.explorer_url}`, 'info');
                    }, 1000);
                }

                setTimeout(() => {
                    window.location.href = this.config.redirectUrl;
                }, 3000);
            } else {
                throw new Error(result.message || 'Verification failed');
            }

        } catch (error) {
            console.error('❌ Backend verification error:', error);
            this.showToast(
                'Transaction successful but verification failed. Please contact support with your transaction hash: ' + txHash.slice(0, 10) + '...',
                'warning'
            );
        }
    }

    async verifyAndSavePlan(txHash, planData) {
        try {
            console.log('🔍 Verifying plan transaction with backend...', {
                txHash,
                planData,
                url: this.config.planPaymentStoreUrl
            });
            
            const requestBody = {
                transaction_hash: txHash,
                wallet_address: this.userAddress,
                amount: parseFloat(planData.paymentAmountWei) / 1e18,
                plan_amount: planData.planAmount,
                currency: 'USDT',
                network: 'BSC',
                plan_description: planData.description,
            };

            console.log('📤 Sending request to backend:', {
                url: this.config.planPaymentStoreUrl,
                body: requestBody
            });
            
            const response = await fetch(this.config.planPaymentStoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.config.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(requestBody),
            });

            console.log('📥 Response received:', {
                status: response.status,
                statusText: response.statusText,
                ok: response.ok
            });

            // Parse response
            let result;
            try {
                result = await response.json();
                console.log('📦 Response body:', result);
            } catch (parseError) {
                console.error('❌ Failed to parse JSON response:', parseError);
                const text = await response.text();
                console.error('Raw response:', text);
                throw new Error('Server returned invalid response. Please try again or contact support.');
            }

            // Check if request was successful
            if (response.ok && result.success) {
                console.log('✅ Plan purchased successfully');
                this.showToast('🎉 Plan purchased successfully!', 'success');
                
                if (result.explorer_url) {
                    setTimeout(() => {
                        this.showToast(`View transaction: ${result.explorer_url}`, 'info');
                    }, 1000);
                }

                // Reload page to show updated plan status
                setTimeout(() => {
                    window.location.reload();
                }, 3000);
            } else {
                // Handle error responses
                const errorMessage = result.message || result.error || 'Verification failed';
                console.error('❌ Backend returned error:', {
                    status: response.status,
                    message: errorMessage,
                    errors: result.errors,
                    details: result.error_details
                });
                
                throw new Error(errorMessage);
            }

        } catch (error) {
            console.error('❌ Backend verification error:', error);
            
            // Show detailed error message
            let errorMessage = error.message || 'Verification failed';
            
            // If it's a network error or parsing error
            if (error.message.includes('Failed to fetch') || error.message.includes('NetworkError')) {
                errorMessage = 'Network error. Please check your connection and try again.';
            } else if (error.message.includes('invalid response')) {
                errorMessage = 'Server error. Please try again or contact support.';
            }
            
            this.showToast(
                `Transaction successful but verification failed: ${errorMessage}. Transaction hash: ${txHash.slice(0, 10)}...`,
                'warning'
            );
            
            // Also log to console for debugging
            console.error('Full error details:', {
                error: error,
                stack: error.stack,
                txHash: txHash,
                planData: planData
            });
        }
    }

    async disconnect() {
        try {
            console.log('🔌 ============ STARTING COMPREHENSIVE WALLET DISCONNECT ============');
            
            // Step 1: Disconnect from Wagmi first
            try {
                console.log('⏳ STEP 1: Disconnecting from Wagmi...');
                const { disconnect: wagmiDisconnect } = await import('@wagmi/core');
                await wagmiDisconnect(this.wagmiAdapter.wagmiConfig);
                console.log('✅ Wagmi disconnected successfully');
            } catch (e) {
                console.warn('⚠️ Wagmi disconnect warning:', e.message);
            }

            // Step 2: Reset modal state
            if (this.modal) {
                try {
                    console.log('⏳ STEP 2: Resetting modal state...');
                    if (typeof this.modal.reset === 'function') {
                        await this.modal.reset();
                        console.log('✅ Reown modal session reset');
                    } else if (typeof this.modal.close === 'function') {
                        this.modal.close();
                        console.log('✅ Reown modal closed');
                    }
                } catch (error) {
                    console.warn('⚠️ Modal reset warning:', error);
                }
            }

            // Step 3: Force disconnect from wallet providers
            if (window.ethereum) {
                try {
                    console.log('⏳ STEP 3: Disconnecting from wallet providers...');
                    
                    // Method 1: Standard disconnect
                    if (window.ethereum.disconnect) {
                        await window.ethereum.disconnect();
                        console.log('✅ Wallet disconnected via disconnect method');
                    }
                    
                    // Method 2: Close method
                    if (window.ethereum.close) {
                        await window.ethereum.close();
                        console.log('✅ Wallet disconnected via close method');
                    }
                    
                    // Method 3: Revoke permissions
                    if (window.ethereum.request) {
                        try {
                            await window.ethereum.request({
                                method: 'wallet_revokePermissions',
                                params: [{
                                    eth_accounts: {}
                                }]
                            });
                            console.log('✅ Wallet disconnected via revoke permissions');
                        } catch (e) {
                            console.log('ℹ️ Revoke permissions not supported');
                        }
                    }
                    
                    // Clear listeners
                    if (window.ethereum.removeAllListeners) {
                        window.ethereum.removeAllListeners();
                        console.log('✅ Wallet provider listeners cleared');
                    }
                    
                    // Reset wallet provider state
                    if (window.ethereum) {
                        window.ethereum.selectedAddress = null;
                        window.ethereum.isConnected = false;
                        if (window.ethereum._state) {
                            window.ethereum._state = {
                                accounts: [],
                                isConnected: false,
                                isUnlocked: false
                            };
                        }
                        console.log('✅ Wallet provider state reset');
                    }
                } catch (error) {
                    console.warn('⚠️ Wallet provider disconnect warning:', error);
                }
            }

            // Step 4: Clear all storage
            try {
                console.log('⏳ STEP 4: Clearing all storage...');
                
                // Clear session storage
                sessionStorage.clear();
                
                // Clear user-scoped localStorage
                const userIdMeta = document.querySelector('meta[name="current-user-id"]');
                const uid = userIdMeta ? userIdMeta.getAttribute('content') : '';
                if (uid) {
                    const keysToRemove = [
                        'walletAddress', 'walletConnected', 'walletType', 'walletAccount', 
                        'isWalletConnected', 'userInitiatedConnect'
                    ];
                    keysToRemove.forEach(key => {
                        localStorage.removeItem(`fgo:${uid}:${key}`);
                    });
                }
                
                // Clear global wallet keys
                const globalKeysToRemove = [
                    'walletAddress', 'walletAccount', 'walletConnected', 'walletType', 
                    'isWalletConnected',
                    'walletconnect', 'walletlink', 'coinbase', 'metamask', 'trust', 'rainbow',
                    'reown', 'appkit', 'modal', 'session', 'wagmi'
                ];
                globalKeysToRemove.forEach(key => {
                    localStorage.removeItem(key);
                    localStorage.removeItem(key.toLowerCase());
                    localStorage.removeItem(key.toUpperCase());
                });
                
                // Clear any keys containing wallet provider names
                Object.keys(localStorage).forEach(key => {
                    if (key.includes('walletconnect') || key.includes('walletlink') || 
                        key.includes('coinbase') || key.includes('metamask') || 
                        key.includes('trust') || key.includes('rainbow') ||
                        key.includes('reown') || key.includes('appkit') || 
                        key.includes('wagmi') || key.includes('modal') || 
                        key.includes('session')) {
                        localStorage.removeItem(key);
                    }
                });
                
                console.log('✅ All wallet storage cleared');
            } catch (error) {
                console.warn('⚠️ Storage clear warning:', error);
            }

            // Step 5: Clear internal state
            this.userAddress = null;
            if (this.type === 'activation') {
                this.updateUIForDisconnectedWallet();
            }
            
            // Step 6: Clear from database
            try {
                console.log('⏳ STEP 5: Clearing wallet from database...');
                await this.clearWalletFromDatabase();
                console.log('✅ Database disconnection completed');
            } catch (error) {
                console.warn('⚠️ Database disconnect warning:', error);
            }

            // Step 7: Clear any remaining global state
            try {
                if (window.wagmiAdapter) {
                    window.wagmiAdapter = null;
                }
                if (window.modal) {
                    window.modal = null;
                }
                
                console.log('✅ Global state cleared');
            } catch (error) {
                console.warn('⚠️ Global state clear warning:', error);
            }

            console.log('✅ ============ WALLET FULLY DISCONNECTED ============');
            
            // Dispatch disconnect event
            if (this.type === 'wallet-connect') {
                window.dispatchEvent(new CustomEvent('walletDisconnected'));
            }

            return true;
        } catch (error) {
            console.error('❌ ============ DISCONNECT ERROR ============');
            console.error(error);
            return false;
        }
    }

    // Also update the clearWalletFromDatabase method to match:
    async clearWalletFromDatabase() {
        try {
            console.log('🗑️ Clearing wallet address from database...');
            
            const clearUrl = this.type === 'wallet-connect' 
                ? '/user/wallet-connect/clear' 
                : '/payments/clear-wallet';
            
            const response = await fetch(clearUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.config.csrfToken,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                console.log('✅ Wallet address cleared from database');
                
                // Clear server wallet meta tag
                const metaTag = document.querySelector('meta[name="server-wallet-address"]');
                if (metaTag) {
                    metaTag.setAttribute('content', '');
                }
                
                return true;
            } else {
                console.warn('⚠️ Failed to clear wallet address:', data.message);
                return false;
            }
        } catch (error) {
            console.error('❌ Error clearing wallet address:', error);
            return false;
        }
    }


    async cleanup() {
        try {
            console.log('🧹 Cleaning up wallet connection...');
            
            if (this.modal) {
                await this.modal.disconnect();
            }
            
            this.userAddress = null;
            this.modal = null;
            this.wagmiAdapter = null;
            
            console.log('✅ Wallet cleanup complete');
        } catch (error) {
            console.error('❌ Cleanup error:', error);
        }
    }

    encodeTransferData(toAddress, amount) {
        const transferSignature = '0xa9059cbb';
        const paddedAddress = toAddress.replace('0x', '').padStart(64, '0');
        const amountHex = BigInt(amount).toString(16).padStart(64, '0');
        return transferSignature + paddedAddress + amountHex;
    }

    setButtonLoading(isLoading, buttonType = 'activation') {
        if (buttonType === 'activation') {
            if (!this.activateBtn || !this.activateBtnText) return;

            if (isLoading) {
                this.activateBtn.disabled = true;
                this.activateBtn.style.opacity = '0.7';
                this.activateBtn.style.cursor = 'not-allowed';
                this.activateBtnText.innerHTML = `
                    <span class="loading-spinner mr-2"></span>
                    Processing...
                `;
            } else {
                this.activateBtn.disabled = false;
                this.activateBtn.style.opacity = '1';
                this.activateBtn.style.cursor = 'pointer';
                this.activateBtnText.textContent = 'Activate Account Now';
            }
        } else {
            const btn = document.getElementById('payNowBtn');
            if (!btn) return;

            if (isLoading) {
                btn.disabled = true;
                btn.style.opacity = '0.7';
                btn.style.cursor = 'not-allowed';
                btn.innerHTML = `
                    <span class="loading-spinner mr-2"></span>
                    Processing...
                `;
            } else {
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.style.cursor = 'pointer';
            }
        }
    }

    hideUnwantedModalOptions() {
        let attemptCount = 0;
        const maxAttempts = 50;
        
        const hideInterval = setInterval(() => {
            attemptCount++;
            
            const modalEl = document.querySelector('w3m-modal');
            if (!modalEl?.shadowRoot) {
                if (attemptCount >= maxAttempts) clearInterval(hideInterval);
                return;
            }

            const shadowRoot = modalEl.shadowRoot;
            const unwantedKeywords = [
                'buy', 'receive', 'fund', 'deposit', 'swap', 'bridge', 
                'explore', 'onramp', 'fiat', 'add funds'
            ];

            const allElements = shadowRoot.querySelectorAll('*');
            allElements.forEach(element => {
                const text = (element.textContent || '').toLowerCase();
                const ariaLabel = (element.getAttribute('aria-label') || '').toLowerCase();
                const dataTestId = (element.getAttribute('data-testid') || '').toLowerCase();
                const allText = `${text} ${ariaLabel} ${dataTestId}`;

                if (unwantedKeywords.some(keyword => allText.includes(keyword))) {
                    element.style.display = 'none';
                    element.style.visibility = 'hidden';
                    element.style.height = '0';
                    element.style.overflow = 'hidden';
                    try { element.remove(); } catch (e) {}
                }
            });

            if (attemptCount >= maxAttempts) clearInterval(hideInterval);
        }, 100);
    }

    updateUIForConnectedWallet() {
        if (this.connectBtn && this.activateBtn && this.walletStatus && this.walletAddressEl && this.disconnectBtn) {
            this.connectBtn.classList.add('hidden');
            this.activateBtn.classList.remove('hidden');
            this.activateBtn.classList.add('flex');
            this.walletStatus.classList.remove('hidden');
            this.disconnectBtn.classList.remove('hidden');
            this.walletAddressEl.textContent = `${this.userAddress.slice(0, 6)}...${this.userAddress.slice(-4)}`;
        }
    }

    updateUIForDisconnectedWallet() {
        if (this.connectBtn && this.activateBtn && this.walletStatus && this.disconnectBtn) {
            this.connectBtn.classList.remove('hidden');
            this.activateBtn.classList.add('hidden');
            this.activateBtn.classList.remove('flex');
            this.walletStatus.classList.add('hidden');
            this.disconnectBtn.classList.add('hidden');
        }
    }

    showToast(message, type = 'info') {
        const colors = {
            success: 'linear-gradient(to right, #10b981, #059669)',
            error: 'linear-gradient(to right, #ef4444, #dc2626)',
            warning: 'linear-gradient(to right, #f59e0b, #d97706)',
            info: 'linear-gradient(to right, #3b82f6, #2563eb)'
        };

        Toastify({
            text: message,
            duration: 5000,
            gravity: "top",
            position: "right",
            backgroundColor: colors[type],
            stopOnFocus: true,
            style: {
                borderRadius: '12px',
                boxShadow: '0 8px 24px rgba(0, 0, 0, 0.4)',
            }
        }).showToast();
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const config = {
        projectId: document.querySelector('meta[name="reown-project-id"]')?.content,
        usdtContract: document.querySelector('meta[name="usdt-contract"]')?.content,
        receiverAddress: document.querySelector('meta[name="admin-wallet-address"]')?.content,
        paymentAmount: document.querySelector('meta[name="payment-amount"]')?.content,
        paymentStoreUrl: document.querySelector('meta[name="payment-store-url"]')?.content,
        planPaymentStoreUrl: document.querySelector('meta[name="plan-payment-store-url"]')?.content,
        redirectUrl: document.querySelector('meta[name="redirect-url"]')?.content,
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.content,
        appIcon: document.querySelector('meta[name="app-icon"]')?.content || window.location.origin + '/assets/images/Binano-favi.png',
    };

    const isWalletConnectPage = document.querySelector('[data-wallet-connect-page]');
    if (isWalletConnectPage) {
        const config = {
            projectId: document.querySelector('meta[name="reown-project-id"]')?.content,
            usdtContract: document.querySelector('meta[name="usdt-contract"]')?.content,
            receiverAddress: document.querySelector('meta[name="admin-wallet-address"]')?.content,
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.content,
            appIcon: document.querySelector('meta[name="app-icon"]')?.content || window.location.origin + '/assets/images/Binano-favi.png',
        };
        
        new WalletPayment(config, 'wallet-connect');
    }

    // Initialize activation payment if on activation page
    if (document.getElementById('connectWalletBtn')) {
        new WalletPayment(config, 'activation');
    }

    // Initialize plan payment if on plans page
    if (document.querySelector('[data-plan-page]')) {
        window.planWalletPayment = new WalletPayment(config, 'plan');
    }
});