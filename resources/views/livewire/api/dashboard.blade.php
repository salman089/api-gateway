<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8 text-gray-800 font-sans">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">API Gateway</h1>
        <p class="text-sm text-gray-500 mt-1">Manage your secret keys, tiers, and monitor real-time traffic.</p>
    </div>

    @if (session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            class="p-4 mb-6 text-sm text-emerald-800 bg-emerald-50 rounded-xl border border-emerald-200 flex items-center shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <div class="lg:col-span-5 space-y-8">

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                <h2 class="text-lg font-bold text-gray-900 mb-5 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                    </svg>
                    Create New Key
                </h2>

                <form wire:submit="generateKey" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Key Name / App Name</label>
                        <input type="text" wire:model="keyName" placeholder="e.g., Mobile App Production"
                               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                        @error('keyName') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rate Limit (Requests per minute)</label>
                        <input type="number" wire:model="rateLimit" placeholder="100" min="1"
                               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                        @error('rateLimit') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="w-full bg-gray-900 text-white font-semibold py-3 rounded-xl hover:bg-gray-800 transition-colors shadow-sm">
                        Generate Secret Key
                    </button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Active Keys</h3>
                <div class="space-y-3">
                    @forelse($apiKeys as $key)
                        <div class="p-4 border border-gray-100 rounded-xl bg-gray-50 group hover:border-indigo-100 hover:bg-indigo-50/30 transition-colors">
                            <div class="flex justify-between items-start mb-2">
                                <p class="font-bold text-gray-900">{{ $key->name }}</p>
                                <button wire:click="deleteKey({{ $key->id }})" wire:confirm="Revoke this key? Apps using it will stop working."
                                        class="text-gray-400 hover:text-red-600 transition-colors" title="Revoke Key">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>

                            <div x-data="{ copied: false }" class="flex items-center justify-between">
                                <div class="flex items-center flex-1 overflow-hidden bg-white border border-gray-200 rounded-lg pr-1">
                                    <code class="text-xs text-indigo-600 px-2 py-1.5 font-mono truncate mr-1 flex-1">
                                        {{ $key->key }}
                                    </code>

                                    <button type="button"
                                        @click="
                                            if (navigator.clipboard && window.isSecureContext) {
                                                navigator.clipboard.writeText('{{ $key->key }}');
                                            } else {
                                                let textArea = document.createElement('textarea');
                                                textArea.value = '{{ $key->key }}';
                                                textArea.style.position = 'fixed';
                                                textArea.style.left = '-9999px';
                                                document.body.appendChild(textArea);
                                                textArea.focus();
                                                textArea.select();
                                                document.execCommand('copy');
                                                textArea.remove();
                                            }
                                            copied = true;
                                            setTimeout(() => copied = false, 2000);
                                        "
                                        class="flex items-center justify-center p-1.5 rounded-md transition-all"
                                        :class="copied ? 'text-emerald-600 bg-emerald-50' : 'text-gray-400 hover:bg-gray-100 hover:text-indigo-600'">

                                        <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path>
                                        </svg>
                                        <svg x-show="copied" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </button>
                                </div>
                                <span class="text-xs font-medium text-gray-500 whitespace-nowrap ml-3">
                                    <span class="text-gray-800 font-bold">{{ $key->rate_limit }}</span> req/min
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4 italic">No active keys. Create one above.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 h-full">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full min-h-[500px]" wire:poll.2s>
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <span class="relative flex h-3 w-3 mr-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                        Live Traffic Monitor
                    </h2>
                    <span class="text-xs text-gray-500 font-medium bg-white px-2 py-1 rounded-md border border-gray-200 shadow-sm">Auto-updating</span>
                </div>

                <div class="overflow-x-auto flex-grow">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-white">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Endpoint</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Client IP</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            @forelse($recentLogs as $log)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        @if ($log->status_code == 200)
                                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-md bg-emerald-100 text-emerald-800 border border-emerald-200">200 OK</span>
                                        @elseif($log->status_code == 429)
                                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-md bg-red-100 text-red-800 border border-red-200">429 BLOCKED</span>
                                        @else
                                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-md bg-amber-100 text-amber-800 border border-amber-200">{{ $log->status_code }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-600 font-mono">{{ $log->endpoint }}</td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500">{{ $log->ip_address }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <p class="text-sm font-medium">Listening for incoming API requests...</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
