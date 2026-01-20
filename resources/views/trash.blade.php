<x-layouts.app :title="__('Trash - Deleted Menu Items')">
    <div
        class="flex h-full w-full flex-1 flex-col gap-6 rounded-2xl
               bg-gradient-to-br from-slate-50 via-indigo-50 to-purple-50
               dark:from-neutral-900 dark:via-neutral-900 dark:to-neutral-800
               p-4 md:p-6 animate-fade-in">

        <!-- Session Messages -->
        @if (session('success'))
            <div id="success-message"
                class="rounded-lg bg-green-100/80 backdrop-blur-xl p-4 text-sm text-green-800 dark:bg-green-900/60 dark:text-green-300"
                role="alert">
                {{ session('success') }}
            </div>

            <script>
                setTimeout(() => {
                    const msg = document.getElementById('success-message');
                    if (msg) {
                        msg.classList.add('opacity-0');
                        setTimeout(() => msg.remove(), 500);
                    }
                }, 3000);
            </script>
        @endif
        @if (session('error'))
            <div class="rounded-lg bg-red-100/80 backdrop-blur-xl p-4 text-sm text-red-800 dark:bg-red-900/60 dark:text-red-300"
                role="alert">
                {{ session('error') }}
            </div>
        @endif

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">🗑️ Trash - Deleted Menu Items</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Items in trash can be restored or permanently deleted
                </p>
            </div>
            <a href="{{ route('dashboard') }}"
                class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md transition hover:scale-[1.03] hover:shadow-lg">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Trash Items Table -->
        <div class="overflow-x-auto rounded-2xl bg-white/80 backdrop-blur-xl shadow-lg dark:bg-neutral-900/60">
            <div class="p-6 border-b border-slate-200 dark:border-neutral-700">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Deleted Menu Items</h2>
            </div>
            <table class="w-full min-w-full text-sm text-left text-slate-700 dark:text-slate-300">
                <thead>
                    <tr class="bg-slate-100 dark:bg-neutral-800/40 border-b border-slate-200 dark:border-neutral-700">
                        <th class="px-4 py-3">Photo</th>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Deleted At</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-neutral-700">
                    @forelse($trashedItems as $item)
                        <tr class="transition hover:bg-red-50/50 dark:hover:bg-neutral-800/60">
                            <td class="px-4 py-3">
                                @if ($item->photo)
                                    <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}"
                                        class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div
                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $item->id }}</td>
                            <td class="px-4 py-3">{{ $item->name }}</td>
                            <td class="px-4 py-3">₱{{ number_format($item->price, 2) }}</td>
                            <td class="px-4 py-3">{{ $item->category->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500 dark:text-slate-400">
                                {{ $item->deleted_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-4 py-3 flex items-center gap-2">
                                <form action="{{ route('menu-items.restore', $item->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800 font-medium">🔄
                                        Restore</button>
                                </form>
                                <form action="{{ route('menu-items.force-delete', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to permanently delete this item? This action cannot be undone.')"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">💀 Delete
                                        Forever</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500 dark:text-slate-400">
                                🗑️ Trash is empty. No deleted items found!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-layouts.app>
