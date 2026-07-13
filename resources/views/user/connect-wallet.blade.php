@extends('layouts.user')
@section('title', 'Connect Wallet')

@section('head')
<meta name="reown-project-id" content="{{ env('REOWN_PROJECT_ID') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="app-icon" content="{{ asset('favicon.ico') }}">
@vite(['resources/js/wallet-payment.js', 'resources/css/toastify.css'])
@endsection

<style>
    /* ========================================
   WALLET CONNECTION PAGE STYLING
   ======================================== */
    
    .wallet-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
    }

    .wallet-card {
        background: linear-gradient(135deg, #0a0a0f 0%, #15151d 100%);
        border-radius: 24px;
        border: 1px solid rgba(63, 182, 244, 0.15);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        padding: 32px;
        position: relative;
        overflow: hidden;
    }

    .wallet-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #3fb6f4, #62bc40);
    }

    .wallet-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .wallet-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(63, 182, 244, 0.15), rgba(98, 188, 64, 0.15));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        border: 2px solid rgba(63, 182, 244, 0.3);
    }

    .wallet-icon i {
        font-size: 36px;
        background: linear-gradient(135deg, #3fb6f4, #62bc40);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .wallet-title {
        color: #fff;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
        text-shadow: 0 0 20px rgba(63, 182, 244, 0.3);
    }

    .wallet-subtitle {
        color: #8F96A0;
        font-size: 1rem;
        line-height: 1.6;
    }

    .wallet-info-box {
        background: linear-gradient(135deg, rgba(63, 182, 244, 0.08) 0%, rgba(98, 188, 64, 0.08) 100%);
        border-radius: 16px;
        border: 1px solid rgba(63, 182, 244, 0.2);
        padding: 20px;
        margin-bottom: 24px;
        backdrop-filter: blur(10px);
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        color: #E0E0E0;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-item i {
        color: #3fb6f4;
        font-size: 20px;
        width: 24px;
        text-align: center;
    }

    .network-selector {
        background: linear-gradient(135deg, rgba(20, 21, 27, 0.6) 0%, rgba(16, 16, 21, 0.8) 100%);
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        padding: 20px;
        margin-bottom: 24px;
    }

    .network-selector h6 {
        color: #8F96A0;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
    }

    .network-options {
        display: flex;
        gap: 12px;
        justify-content: center;
    }

    .network-option {
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 16px 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .network-option:hover {
        border-color: rgba(63, 182, 244, 0.4);
        background: rgba(63, 182, 244, 0.08);
    }

    .network-option.active {
        border-color: #3fb6f4;
        background: rgba(63, 182, 244, 0.15);
    }

    .network-option .network-name {
        color: #fff;
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 4px;
    }

    .network-option .network-type {
        color: #8F96A0;
        font-size: 0.75rem;
    }

    .btn-connect-wallet {
        background: linear-gradient(135deg, #3fb6f4, #62bc40) !important;
        border: none;
        border-radius: 16px;
        padding: 18px 32px !important;
        font-weight: 700;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 8px 24px rgba(63, 182, 244, 0.4);
        transition: all 0.3s ease;
        width: 100%;
        color: #fff !important;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .btn-connect-wallet:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(63, 182, 244, 0.5);
    }

    .btn-connect-wallet:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-back {
        background: transparent;
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 16px 32px;
        font-weight: 600;
        font-size: 1rem;
        color: #8F96A0;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 16px;
    }

    .btn-back:hover {
        border-color: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .wallet-status {
        text-align: center;
        padding: 16px;
        border-radius: 12px;
        margin-bottom: 24px;
        display: none;
    }

    .wallet-status.info {
        background: rgba(63, 182, 244, 0.1);
        border: 1px solid rgba(63, 182, 244, 0.3);
        color: #3fb6f4;
        display: block;
    }

    .wallet-status.success {
        background: rgba(98, 188, 64, 0.1);
        border: 1px solid rgba(98, 188, 64, 0.3);
        color: #62bc40;
    }

    .wallet-status.error {
        background: rgba(240, 92, 82, 0.1);
        border: 1px solid rgba(240, 92, 82, 0.3);
        color: #F05C52;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .wallet-card {
            padding: 24px;
        }

        .wallet-title {
            font-size: 1.5rem;
        }

        .wallet-subtitle {
            font-size: 0.9rem;
        }

        .network-options {
            flex-direction: column;
        }

        .btn-connect-wallet {
            font-size: 1rem;
            padding: 16px 24px !important;
        }
    }
</style>

@section('content')
<div class="col-lg-10 col-md-9 px-4 py-4">
    <div class="tf-container">

        {{-- Page Header --}}
        <div class="section-title d-flex justify-content-between align-items-center mt-16">
            <a href="{{ route('user.investment') }}" class="icon back-btn"><i class="icon-back"></i></a>
            <h3>Connect Wallet</h3>
        </div>

        {{-- Wallet Connection Card --}}
        <div class="wallet-container mt-4" data-wallet-connect-page>
            <div class="wallet-card">
                
                {{-- Header --}}
                <div class="wallet-header">
                    <div class="wallet-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h2 class="wallet-title">Connect Your Wallet</h2>
                    <p class="wallet-subtitle">
                        Connect your USDT wallet to complete your investment transaction securely
                    </p>
                </div>

                {{-- Status Message --}}
                <div class="wallet-status info" id="walletStatus">
                    <i class="bi bi-info-circle me-2"></i>
                    <span>Wallet connection will be enabled soon. Reown AppKit integration is pending.</span>
                </div>

                {{-- Information Box --}}
                <div class="wallet-info-box">
                    <div class="info-item">
                        <i class="bi bi-shield-check"></i>
                        <span>Secure and encrypted connection</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-lightning-charge"></i>
                        <span>Fast transaction processing</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-lock"></i>
                        <span>Your keys remain in your wallet</span>
                    </div>
                </div>

                {{-- Network Information --}}
                <div class="network-selector">
                    <h6>Network</h6>
                    <div class="network-options">
                        <div class="network-option active" style="cursor: default;">
                            <div class="network-name">BEP20</div>
                            <div class="network-type">Binance Smart Chain</div>
                        </div>
                    </div>
                </div>

                {{-- Connect Button --}}
                <button class="btn btn-connect-wallet" id="connectWalletBtn">
                    <i class="bi bi-wallet2"></i>
                    <span>Connect Wallet</span>
                </button>

                {{-- Wallet Connected Info --}}
                <div class="wallet-connected-box" id="walletConnectedBox" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-white-50 mb-1" style="font-size: 0.85rem; font-weight: 600;">Connected Wallet</h6>
                            <p class="text-white mb-0" id="walletAddress" style="font-size: 1.1rem; font-weight: 700;">0x0000...0000</p>
                        </div>
                        <button class="btn btn-danger" id="disconnectWalletBtn" onclick="disconnectWalletInline()" style="
                            padding: 8px 16px;
                            font-size: 0.9rem;
                            border-radius: 8px;
                            display: none;
                        ">
                            <i class="bi bi-x-circle me-1"></i>Disconnect
                        </button>
                    </div>
                </div>

                {{-- Back Button --}}
                <a href="{{ route('user.investment') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Back to Investments
                </a>

            </div>
        </div>

    </div>
</div>
@endsection

@section('js')
<script>
async function disconnectWalletInline() {
    const disconnectBtn = document.getElementById('disconnectWalletBtn');
    const connectBtn = document.getElementById('connectWalletBtn');
    const walletBox = document.getElementById('walletConnectedBox');
    
    disconnectBtn.disabled = true;
    disconnectBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Disconnecting...';
    
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Clear from database
        const response = await fetch('/dashboard/wallet-connect/clear', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Clear localStorage
            sessionStorage.clear();
            const keysToRemove = [];
            for (let i = 0; i < localStorage.length; i++) {
                const key = localStorage.key(i);
                if (key && (key.includes('wallet') || key.includes('wc@2') || key.includes('@w3m') || key.includes('wagmi') || key.includes('reown'))) {
                    keysToRemove.push(key);
                }
            }
            keysToRemove.forEach(key => localStorage.removeItem(key));
            
            // Update UI
            if (walletBox) walletBox.style.display = 'none';
            if (connectBtn) connectBtn.style.display = 'block';
            
            // Dispatch event to notify other pages
            window.dispatchEvent(new CustomEvent('walletDisconnected'));
            
            // Simple success feedback without alert
            disconnectBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Disconnected';
            setTimeout(() => {
                if (walletBox) walletBox.style.display = 'none';
                if (connectBtn) connectBtn.style.display = 'block';
            }, 500);
        } else {
            alert('❌ Failed to clear from database: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        alert('❌ Error: ' + error.message);
    } finally {
        disconnectBtn.disabled = false;
        disconnectBtn.innerHTML = '<i class="bi bi-x-circle me-1"></i>Disconnect';
    }
}
</script>
{{-- Wallet connection logic is handled by wallet-payment.js --}}
@endsection
