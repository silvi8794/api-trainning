@if ($errors->any())
    <div class="mb-8 p-5 rounded-2xl bg-red-500/10 border border-red-500/30 text-red-400">
        <div class="flex items-center gap-2 mb-2 font-semibold">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            <span>Revisá los siguientes errores:</span>
        </div>
        <ul class="list-disc list-inside space-y-1 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
