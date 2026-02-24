<div id="content-loading" 
    x-data="{ isLoading: true }"
    x-show="isLoading"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-init="window.addEventListener('load', () => { setTimeout(() => isLoading = false, 500) })"
    class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="loading-container backdrop-blur-md bg-white/30 p-8 rounded-2xl shadow-2xl">
        <div class="loading-spinner"></div>
        <div class="loading-text">Loading...</div>
    </div>
</div>

<style>
    #content-loading {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }

    .loading-container {
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .loading-spinner {
        width: 60px;
        height: 60px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-top: 4px solid #8fd29f;
        border-radius: 50%;
        animation: spin 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
        margin: 0 auto 20px;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.2);
    }

    .loading-text {
        color: #1f2937;
        font-size: 18px;
        font-weight: 500;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        letter-spacing: 0.5px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<script>
    // Fungsi untuk menampilkan loading
    function showLoading() {
        document.getElementById('content-loading').style.display = 'flex';
    }

    // Fungsi untuk menyembunyikan loading
    function hideLoading() {
        document.getElementById('content-loading').style.display = 'none';
    }

    // Sembunyikan loading secara default
    document.addEventListener('DOMContentLoaded', function() {
        hideLoading();
    });
</script>
    