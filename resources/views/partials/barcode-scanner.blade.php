<div x-data="barcodeScanner()" x-cloak>
    <button type="button" @click="open = true; startScanner()"
            class="inline-flex items-center gap-2 border border-brand text-brand px-4 py-2.5 rounded-lg hover:bg-brand/5 text-sm font-medium">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h2m14 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
        {{ __('barcode.scan') }}
    </button>

    <div x-show="open" class="fixed inset-0 z-[100] bg-black/60 flex items-center justify-center p-4" @keydown.escape.window="closeScanner()">
        <div class="bg-white rounded-xl max-w-lg w-full p-6" @click.outside="closeScanner()">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg">{{ __('barcode.scan_title') }}</h3>
                <button type="button" @click="closeScanner()" class="text-slate-500 hover:text-slate-800">{{ __('barcode.close') }}</button>
            </div>
            <div id="barcode-reader" class="w-full rounded-lg overflow-hidden bg-slate-900 min-h-[240px]"></div>
            <p x-show="error" x-text="error" class="text-red-600 text-sm mt-2"></p>
            <form action="{{ route('search.barcode') }}" method="GET" class="mt-4 flex gap-2">
                <input type="text" name="code" x-model="manualCode" placeholder="{{ __('barcode.placeholder') }}"
                       class="flex-1 border rounded-lg px-3 py-2 text-sm">
                <button type="submit" class="bg-brand text-white px-4 py-2 rounded-lg text-sm">{{ __('barcode.search') }}</button>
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
        open: false,
        manualCode: '',
        error: '',
        scanner: null,
        async startScanner() {
            this.error = '';
            await this.$nextTick();
            if (typeof Html5Qrcode === 'undefined') {
                this.error = '{{ __('barcode.camera_error') }}';
                return;
            }
            if (this.scanner) return;
            try {
                this.scanner = new Html5Qrcode('barcode-reader');
                await this.scanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 250, height: 150 } },
                    (decoded) => {
                        this.manualCode = decoded;
                        window.location.href = '{{ route('search.barcode') }}?code=' + encodeURIComponent(decoded);
                    },
                    () => {}
                );
            } catch (e) {
                this.error = '{{ __('barcode.camera_error') }}';
            }
        },
        async closeScanner() {
            this.open = false;
            if (this.scanner) {
                try { await this.scanner.stop(); } catch (e) {}
                this.scanner.clear();
                this.scanner = null;
            }
        }
    };
}
</script>
@endpush
@endonce
