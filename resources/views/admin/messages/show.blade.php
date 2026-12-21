<x-admin-layout :title="$title">
    <div class="max-w-2xl rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-7">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-lg text-slate-900">{{ $message->subject ?: 'বিষয় নেই' }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $message->name }} · {{ $message->email }}</p>
            </div>
            <span class="text-xs text-slate-400">{{ $message->created_at->format('d M, Y h:i A') }}</span>
        </div>
        <p class="mt-5 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $message->message }}</p>

        <div class="mt-7 flex items-center gap-3">
            <a href="mailto:{{ $message->email }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition">
                রিপ্লাই করুন
            </a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('আপনি কি নিশ্চিত?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-red-600 ring-1 ring-red-200 hover:bg-red-50 transition cursor-pointer">মুছুন</button>
            </form>
            <a href="{{ route('admin.messages.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50 transition">ফিরে যান</a>
        </div>
    </div>
</x-admin-layout>
