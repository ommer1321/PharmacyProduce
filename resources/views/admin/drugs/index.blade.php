@extends('layouts.admin')

@section('title', __('nav.drugs'))

@section('content')
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <h1 class="text-2xl font-bold">{{ __('nav.drugs') }}</h1>
    <a href="{{ route('admin.drugs.create') }}" class="bg-brand text-white px-4 py-2 rounded-lg text-sm">{{ __('drugs.add_drug') }}</a>
</div>

<form method="GET" class="mb-4 flex gap-2">
    <input type="search" name="q" value="{{ $query }}" placeholder="{{ __('drugs.search_placeholder') }}" class="border rounded-lg px-4 py-2 flex-1 max-w-md">
    <button type="submit" class="bg-slate-200 px-4 py-2 rounded-lg text-sm">{{ __('nav.search') }}</button>
</form>

<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr>
                <th class="p-3 text-left">{{ __('drugs.trade_name') }}</th>
                <th class="p-3 text-left hidden md:table-cell">{{ __('drugs.manufacturer') }}</th>
                <th class="p-3 text-right">{{ __('drugs.actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($drugs as $drug)
                <tr>
                    <td class="p-3 font-medium">{{ $drug->trade_name }}</td>
                    <td class="p-3 hidden md:table-cell text-slate-500">{{ $drug->manufacturer ?? '—' }}</td>
                    <td class="p-3 text-right space-x-2">
                        @foreach(config('app.available_locales') as $loc)
                            <a href="{{ route('admin.prospectus.edit', [$drug, $loc]) }}" class="text-brand hover:underline uppercase text-xs">{{ $loc }}</a>
                        @endforeach
                        <a href="{{ route('admin.drugs.edit', $drug) }}" class="text-slate-600 hover:underline">{{ __('drugs.edit_drug') }}</a>
                        <form method="POST" action="{{ route('admin.drugs.destroy', $drug) }}" class="inline" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">{{ __('drugs.delete_drug') }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $drugs->links() }}</div>
@endsection
