<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Blood Reports</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto">
            <div class="mb-4">
                <a href="{{ route('blood-reports.pdf') }}" class="btn-primary">
                    Export PDF
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-bold">Total Donation Records</h3>
                    <p class="text-2xl">{{ $totalDonationRecords }}</p>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-bold">Total Available Blood Bags</h3>
                    <p class="text-2xl">{{ $totalAvailableBloodBags }}</p>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-bold">Total Used Blood Bags</h3>
                    <p class="text-2xl">{{ $totalUsedBloodBags }}</p>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-bold">Total Expired Blood Bags</h3>
                    <p class="text-2xl">{{ $totalExpiredBloodBags }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h2 class="text-3xl font-bold mb-4">Blood Type Summary Table</h2>
                <table class="w-full border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-4 text-left">Blood Type</th>
                            <th class="border p-4 text-left">Total Bags</th>
                            <th class="border p-4 text-left">Available</th>
                            <th class="border p-4 text-left">Used</th>
                            <th class="border p-4 text-left">Expired</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bloodSummary as $summary)
                            <tr>
                                <td class="border p-4">{{ $summary->blood_type }}</td>
                                <td class="border p-4">{{ $summary->total_bags }}</td>
                                <td class="border p-4">{{ $summary->available_bags }}</td>
                                <td class="border p-4">{{ $summary->used_bags }}</td>
                                <td class="border p-4">{{ $summary->expired_bags }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">Table of Records</h3>
                <table class="w-full border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Donor Name</th>
                            <th class="border p-2">Blood Type</th>
                            <th class="border p-2">Bags</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Donation Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bloodDonations as $donation)
                            <tr>
                                <td class="border p-2">{{ $donation->donor_name }}</td>
                                <td class="border p-2">{{ $donation->blood_type }}</td>
                                <td class="border p-2">{{ $donation->bags }}</td>
                                <td class="border p-2">{{ ucfirst($donation->status) }}</td>
                                <td class="border p-2">{{ $donation->donation_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>