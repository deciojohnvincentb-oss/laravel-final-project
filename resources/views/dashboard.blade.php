<x-layouts.app :title="__('Dashboard')">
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

        <!-- Stats Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <!-- Total Menu Items -->
            <div
                class="relative overflow-hidden rounded-2xl border border-white/40
                       bg-gradient-to-br from-blue-500/10 to-indigo-500/20
                       backdrop-blur-xl shadow-lg transition hover:scale-[1.02] hover:shadow-xl">
                <div class="flex items-center justify-between p-6">
                    <div>
                        <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            Total Menu Items
                        </p>
                        <h3 class="mt-2 text-4xl font-bold text-slate-900 dark:text-white">
                            {{ number_format($totalItems) }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Main dishes, sides & desserts
                        </p>
                    </div>
                    <div class="rounded-full bg-blue-500/20 p-4">
                        <svg class="h-7 w-7 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Active Categories -->
            <div
                class="relative overflow-hidden rounded-2xl border border-white/40
                       bg-gradient-to-br from-green-500/10 to-emerald-500/20
                       backdrop-blur-xl shadow-lg transition hover:scale-[1.02] hover:shadow-xl">
                <div class="flex items-center justify-between p-6">
                    <div>
                        <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            Active Categories
                        </p>
                        <h3 class="mt-2 text-4xl font-bold text-slate-900 dark:text-white">
                            {{ number_format($totalCategories) }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Appetizers, Mains, Drinks, etc.
                        </p>
                    </div>
                    <div class="rounded-full bg-green-500/20 p-4">
                        <svg class="h-7 w-7 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13M12 6.253C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253M12 6.253C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Avg. Menu Price -->
            <div
                class="relative overflow-hidden rounded-2xl border border-white/40
                       bg-gradient-to-br from-purple-500/10 to-pink-500/20
                       backdrop-blur-xl shadow-lg transition hover:scale-[1.02] hover:shadow-xl">
                <div class="flex items-center justify-between p-6">
                    <div>
                        <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            Avg. Menu Price
                        </p>
                        <h3 class="mt-2 text-4xl font-bold text-slate-900 dark:text-white">
                            ₱{{ number_format($averagePrice, 2) }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Calculated from all items
                        </p>
                    </div>
                    <div class="rounded-full bg-purple-500/20 p-4">
                        <svg class="h-7 w-7 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add New Menu Item Form -->
        <div
            class="mb-6 rounded-2xl bg-white/80 backdrop-blur-xl border border-white/40 shadow-lg
                   dark:bg-neutral-900/60 dark:border-neutral-700">
            <div class="p-6">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Add New Menu Item</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                    Enter details for the new dish, including category.
                </p>

                <div class="mb-4">
                    <a href="{{ route('menu-items.export-pdf') }}"
                        class="rounded-xl bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md transition hover:scale-[1.03] hover:shadow-lg">
                        📄 Export PDF
                    </a>
                </div>

                <form action="{{ route('menu-items.store') }}" method="POST" enctype="multipart/form-data"
                    class="grid gap-4 md:grid-cols-2">
                    @csrf
                    <!-- Name -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Item Name
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm
                                   focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                   dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Price (₱)
                        </label>
                        <input type="number" name="price" value="{{ old('price') }}" step="0.01"
                            placeholder="99.99" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm
                                   focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                   dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                        @error('price')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Category
                        </label>
                        <select name="category_id" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm
                                   focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                   dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                            <option value="" disabled selected>Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Description
                        </label>
                        <input type="text" name="description" value="{{ old('description') }}"
                            placeholder="Optional description"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm
                                   focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                   dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Photo -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Photo
                        </label>
                        <input type="file" name="photo" accept="image/*"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm
                                   focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                   dark:border-neutral-600 dark:bg-neutral-800 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-l-xl file:border-0 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-700 dark:file:bg-neutral-700 dark:file:text-slate-300">
                        @error('photo')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                            class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md transition hover:scale-[1.03] hover:shadow-lg">
                            ➕ Add Menu Item
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Search & Filter Menu Items -->
        <div
            class="mb-6 rounded-2xl bg-white/80 backdrop-blur-xl border border-white/40 shadow-lg dark:bg-neutral-900/60">
            <div class="p-6">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Search & Filter Menu Items</h2>

                <form method="GET" action="{{ route('dashboard') }}" class="grid gap-4 md:grid-cols-3">
                    <!-- Search by Name -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Search by Name
                        </label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Enter menu item name..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm
                                   focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                   dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <!-- Filter by Category -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Filter by Category
                        </label>
                        <select name="category_id"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm
                                   focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                   dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-end gap-2">
                        <button type="submit"
                            class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-2 text-sm font-semibold text-white shadow-md transition hover:scale-[1.03] hover:shadow-lg">
                            🔍 Search & Filter
                        </button>

                        @if (request('search') || request('category_id'))
                            <a href="{{ route('dashboard') }}"
                                class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:border-neutral-600 dark:text-slate-300 dark:hover:bg-neutral-700">
                                🗑️ Clear
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Active Filters Indicator -->
                @if (request('search') || request('category_id'))
                    <div
                        class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                        <p class="text-sm text-blue-800 dark:text-blue-300">
                            <strong>Active Filters:</strong>
                            @if (request('search'))
                                Search: "{{ request('search') }}"
                            @endif
                            @if (request('search') && request('category_id'))
                                |
                            @endif
                            @if (request('category_id'))
                                Category: {{ $categories->find(request('category_id'))->name ?? 'Unknown' }}
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Menu List Table -->
        <div class="overflow-x-auto rounded-2xl bg-white/80 backdrop-blur-xl shadow-lg dark:bg-neutral-900/60">
            <h2 class="p-6 text-lg font-bold text-slate-900 dark:text-white">Menu List</h2>
            <table class="w-full min-w-full text-sm text-left text-slate-700 dark:text-slate-300">
                <thead>
                    <tr class="bg-slate-100 dark:bg-neutral-800/40 border-b border-slate-200 dark:border-neutral-700">
                        <th class="px-4 py-3">Photo</th>
                        <th class="px-4 py-3">id</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-neutral-700">
                    @forelse($menuItems as $menuItem)
                        <tr class="transition hover:bg-indigo-50/50 dark:hover:bg-neutral-800/60">
                            <td class="px-4 py-3">
                                @if ($menuItem->photo)
                                    <img src="{{ asset('storage/' . $menuItem->photo) }}"
                                        alt="{{ $menuItem->name }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div
                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($menuItem->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">{{ $menuItem->name }}</td>
                            <td class="px-4 py-3">₱{{ number_format($menuItem->price, 2) }}</td>
                            <td class="px-4 py-3">{{ $menuItem->description ?? 'N/A' }}</td>
                            <td class="px-4 py-3 flex items-center gap-2">
                                <button
                                    onclick='editMenuItems({{ $menuItem->id }}, @json($menuItem->name), @json($menuItem->price), @json($menuItem->description), @json($menuItem->category_id))'
                                    class="text-blue-600 hover:text-blue-800 font-medium">✏️ Edit</button>
                                <form action="{{ route('menu-items.destroy', $menuItem) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to move this item to trash?')"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">🗑️
                                        Trash</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-4 py-8 text-center text-sm text-slate-500 dark:text-slate-400">
                                No Menu found. Add your first menu above!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Edit Student Modal -->
        <!-- Edit Menu Modal -->
        <div id="editMenuModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
            <div
                class="w-full max-w-2xl rounded-2xl bg-white/90 backdrop-blur-xl shadow-2xl dark:bg-neutral-800/80 p-6">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Edit Menu Item</h2>

                <form id="editMenuForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Name</label>
                            <input type="text" id="edit_name" name="name" required
                                class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                        </div>
                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Price</label>
                            <input type="number" id="edit_price" name="price" step="0.01" required
                                class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                        </div>
                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Description</label>
                            <input type="text" id="edit_description" name="description"
                                class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                        </div>
                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Category</label>
                            <select id="edit_category_id" name="category_id" required
                                class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                                <option value="">Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Photo
                                (Optional - Leave empty to keep current photo)</label>
                            <input type="file" id="edit_photo" name="photo" accept="image/*"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm
                                       focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                       dark:border-neutral-600 dark:bg-neutral-800 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-l-xl file:border-0 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-700 dark:file:bg-neutral-700 dark:file:text-slate-300">
                            @error('photo')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" onclick="closeEditMenuModal()"
                            class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:border-neutral-600 dark:text-slate-300 dark:hover:bg-neutral-700">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:scale-105 transition">
                            Update Menu Item
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function editMenuItems(id, name, price, description, categoryId) {
            const modal = document.getElementById('editMenuModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.getElementById('editMenuForm').action = `/menu-items/${id}`;

            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_description').value = description ?? '';
            document.getElementById('edit_category_id').value = categoryId ?? '';
        }

        function closeEditMenuModal() {
            const modal = document.getElementById('editMenuModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>


</x-layouts.app>
