<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">View Blood Record</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow-sm rounded-lg p-6 space-y-3">
                <p><strong>Donor Name:</strong> {{ $bloodDonation->donor_name }}</p>
                <p><strong>Blood Type:</strong> {{ $bloodDonation->blood_type }}</p>
                <p><strong>Bags:</strong> {{ $bloodDonation->bags }}</p>
                <p><strong>Status:</strong> {{ ucfirst($bloodDonation->status) }}</p>
                <p><strong>Donation Date:</strong> {{ $bloodDonation->donation_date }}</p>

                <a href="{{ route('blood-donations.index') }}" class="btn-secondary inline-block">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-app-layout>