<div>
    <div>
        <div class="flex justify-between mx-7">
            <h2 class="text-2xl font-bold">Payments</h2>
        </div>

        <div class="overflow-auto rounded-lg border border-gray-200 shadow-md m-5">

            <div class="w-full m-4 flex flex-wrap gap-4">
                <div class="w-1/3">
                    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="search" wire:model="search" id="default-search" name="search" class="block w-full p-4 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" placeholder="Search by customer name, email, reference code...">
                    </div>
                </div>

                <div class="flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Method</label>
                        <select wire:model="filterMethod" class="border text-gray-900 border-gray-300 rounded-lg p-2">
                            <option value="">All Methods</option>
                            <option value="qr">QR</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select wire:model="filterStatus" class="border text-gray-900 border-gray-300 rounded-lg p-2">
                            <option value="">All Status</option>
                            <option value="paid">Paid</option>
                            <option value="pending">Pending</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
            </div>

            <table class="w-full border-collapse bg-white text-left text-sm text-gray-500 overflow-x-scroll min-w-screen">
                <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="pl-6 py-4 font-medium text-gray-900">ID</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Customer</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Method</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Reference Code</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Amount</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Status</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Proof</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Date</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 border-t border-gray-100">

                @if($payments->count() == 0)
                    <tr class="hover:bg-gray-50 text-center">
                        <td class="pl-6 py-4 max-w-0" colspan="8">No Payments Found</td>
                    </tr>
                @else
                    @foreach ($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="pl-6 py-4 max-w-0">{{ $payment->id }}</td>
                            <td class="px-6 py-4 max-w-xs font-medium text-gray-700">
                                {{ $payment->user?->name ?? 'N/A' }}
                                <div class="text-xs text-gray-500">{{ $payment->user?->email ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $payment->method == 'qr' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ strtoupper($payment->method) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 max-w-xs">{{ $payment->reference_code ?? '-' }}</td>
                            <td class="px-6 py-4 max-w-xs">IDR {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 max-w-xs">
                                @if($payment->status == 'paid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Paid</span>
                                @elseif($payment->status == 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Rejected</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                @if($payment->proof_path)
                                    @php
                                        $extension = pathinfo($payment->proof_path, PATHINFO_EXTENSION);
                                        $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    @endphp
                                    @if($isImage)
                                        <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $payment->proof_path) }}" alt="Proof" class="h-16 w-16 object-cover rounded border hover:opacity-80 transition">
                                        </a>
                                    @else
                                        <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" class="text-pink-600 hover:text-pink-800 underline text-sm">
                                            View Proof (PDF)
                                        </a>
                                    @endif
                                @else
                                    <span class="text-gray-400">No proof</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 max-w-xs text-sm">
                                {{ $payment->created_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                    @endforeach
                @endif

                </tbody>
            </table>
            <div class="p-5">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>

