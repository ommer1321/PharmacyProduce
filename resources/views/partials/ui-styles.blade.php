<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; -webkit-tap-highlight-color: transparent; }
    .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
        min-height: 3rem; padding: 0.75rem 1.25rem;
        font-weight: 600; font-size: 0.9375rem; line-height: 1.25;
        border-radius: 1rem; transition: all 0.15s ease;
        touch-action: manipulation; cursor: pointer;
    }
    .btn:active { transform: scale(0.97); }
    .btn-primary {
        background: linear-gradient(135deg, #0D6E6E 0%, #0a8585 100%);
        color: white; box-shadow: 0 4px 14px rgba(13, 110, 110, 0.35);
    }
    .btn-primary:hover { box-shadow: 0 6px 20px rgba(13, 110, 110, 0.45); }
    .btn-accent {
        background: linear-gradient(135deg, #E8A838 0%, #f0b84d 100%);
        color: #1a2332; box-shadow: 0 4px 14px rgba(232, 168, 56, 0.4);
    }
    .btn-outline {
        background: white; color: #0D6E6E;
        border: 2px solid #0D6E6E;
    }
    .btn-outline:hover { background: #f0fafa; }
    .btn-ghost {
        background: rgba(255,255,255,0.15); color: white;
        border: 2px solid rgba(255,255,255,0.4);
    }
    .btn-ghost:hover { background: rgba(255,255,255,0.25); }
    .btn-sm { min-height: 2.5rem; padding: 0.5rem 1rem; font-size: 0.875rem; border-radius: 0.75rem; }
    .btn-block { width: 100%; }
    .input {
        width: 100%; min-height: 3rem; padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0; border-radius: 1rem;
        font-size: 1rem; background: white;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .input:focus {
        outline: none; border-color: #0D6E6E;
        box-shadow: 0 0 0 4px rgba(13, 110, 110, 0.12);
    }
    .select {
        min-height: 3rem; padding: 0.75rem 2.5rem 0.75rem 1rem;
        border: 2px solid #e2e8f0; border-radius: 1rem;
        font-size: 0.9375rem; background: white;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 0.75rem center;
        background-size: 1.25rem;
    }
    .card {
        background: white; border-radius: 1.25rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 4px 12px rgba(15, 23, 42, 0.04);
        border: 1px solid rgba(226, 232, 240, 0.8);
    }
    .card-hover { transition: transform 0.15s, box-shadow 0.15s; }
    .card-hover:active { transform: scale(0.99); }
    @media (hover: hover) {
        .card-hover:hover {
            box-shadow: 0 8px 24px rgba(13, 110, 110, 0.12);
            border-color: #0D6E6E;
        }
    }
    .chip {
        display: inline-flex; align-items: center;
        padding: 0.35rem 0.75rem; border-radius: 9999px;
        font-size: 0.8125rem; font-weight: 500;
        background: #f1f5f9; color: #475569;
    }
    .page-title { font-size: 1.5rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; }
    @media (min-width: 768px) { .page-title { font-size: 1.875rem; } }
    .safe-bottom { padding-bottom: calc(5.5rem + env(safe-area-inset-bottom)); }
    @media (min-width: 768px) { .safe-bottom { padding-bottom: 2rem; } }
</style>
