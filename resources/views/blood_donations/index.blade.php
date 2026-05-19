<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Blood</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('blood-donations.create') }}" class="btn-primary">
                    Add Blood Record
                </a>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <table class="w-full border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Donor Name</th>
                            <th class="border p-2">Blood Type</th>
                            <th class="border p-2">Bags</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Donation Date</th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bloodDonations as $bloodDonation)
                            <tr>
                                <td class="border p-2">{{ $bloodDonation->donor_name }}</td>
                                <td class="border p-2">{{ $bloodDonation->blood_type }}</td>
                                <td class="border p-2">{{ $bloodDonation->bags }}</td>
                                <td class="border p-2 capitalize">{{ $bloodDonation->status }}</td>
                                <td class="border p-2">{{ $bloodDonation->donation_date }}</td>
                                <td class="border p-2">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('blood-donations.show', $bloodDonation) }}" class="btn-secondary btn-sm">
                                            View
                                        </a>

                                        <a href="{{ route('blood-donations.edit', $bloodDonation) }}" class="btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('blood-donations.destroy', $bloodDonation) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this record?')" class="btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border p-2 text-center">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $bloodDonations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>