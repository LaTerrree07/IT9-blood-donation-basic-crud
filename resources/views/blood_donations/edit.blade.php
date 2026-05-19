<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Blood Record</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form action="{{ route('blood-donations.update', $bloodDonation) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium">Donor Name</label>
                        <input type="text" name="donor_name" value="{{ $bloodDonation->donor_name }}" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Blood Type</label>
                        <select name="blood_type" class="w-full border rounded p-2" required>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $type)
                                <option value="{{ $type }}" {{ $bloodDonation->blood_type == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Bags</label>
                        <input type="number" name="bags" value="{{ $bloodDonation->bags }}" class="w-full border rounded p-2" min="1" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Status</label>
                        <select name="status" class="w-full border rounded p-2" required>
                            <option value="available" {{ $bloodDonation->status == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="used" {{ $bloodDonation->status == 'used' ? 'selected' : '' }}>Used</option>
                            <option value="expired" {{ $bloodDonation->status == 'expired' ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Donation Date</label>
                        <input type="date" name="donation_date" value="{{ $bloodDonation->donation_date }}" class="w-full border rounded p-2" required>
                    </div>

                    <button type="submit" class="btn-warning">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>