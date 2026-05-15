@php $variant = $variant ?? 'default'; @endphp
<div x-data="barcodeScanner()" x-cloak>
    <button type="button" @click="open = true; startScanner()"
            class="btn w-full {{ $variant === 'hero' ? 'btn-ghost' : 'btn-outline' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h2m14 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
        {{ __('barcode.scan') }}
    </button>

    <div x-show="open" class="fixed inset-0 z-[100] bg-black/70 flex items-end sm:items-center justify-center p-0 sm:p-4" @keydown.escape.window="closeScanner()">
        <div class="bg-white rounded-t-3xl sm:rounded-2xl max-w-lg w-full p-6 max-h-[90vh] overflow-y-auto" @click.outside="closeScanner()">
            <div class="w-12 h-1 bg-slate-200 rounded-full mx-auto mb-4 sm:hidden"></div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-slate-900">{{ __('barcode.scan_title') }}</h3>
                <button type="button" @click="closeScanner()" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 text-slate-600">{{ __('barcode.close') }}</button>
            </div>
            <div id="barcode-reader" class="w-full rounded-2xl overflow-hidden bg-slate-900 min-h-[220px]"></div>
            <p x-show="error" x-text="error" class="text-red-600 text-sm mt-3 font-medium"></p>
            <form action="{{ route('search.barcode') }}" method="GET" class="mt-4 flex flex-col sm:flex-row gap-2">
                <input type="text" name="code" x-model="manualCode" placeholder="{{ __('barcode.placeholder') }}" class="input flex-1">
                <button type="submit" class="btn btn-primary sm:flex-shrink-0">{{ __('barcode.search') }}</button>
            </form>
        </div>
    </div>
</div>

@once
@push('head')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush
@push('scripts')
<script>
function barcodeScanner() {
    return {
        open: false, manualCode: '', error: '', scanner: null,
        async startScanner() {
            this.error = '';
            await this.$nextTick();
            if (typeof Html5Qrcode === 'undefined') { this.error = @json(__('barcode.camera_error')); return; }
            if (this.scanner) return;
            try {
                this.scanner = new Html5Qrcode('barcode-reader');
                await this.scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: { width: 250, height: 150 } },
                    (decoded) => { window.location.href = '{{ route('search.barcode') }}?code=' + encodeURIComponent(decoded); }, () => {});
            } catch (e) { this.error = @json(__('barcode.camera_error')); }
        },
        async closeScanner() {
            this.open = false;
            if (this.scanner) { try { await this.scanner.stop(); } catch (e) {} this.scanner.clear(); this.scanner = null; }
        }
    };
}
document.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash === '#scan') {
        const btn = document.querySelector('[x-data*="barcodeScanner"] button');
        btn?.click();
    }
});
</script>
@endpush
@endonce
