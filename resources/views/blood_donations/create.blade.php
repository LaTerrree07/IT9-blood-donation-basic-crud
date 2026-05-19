<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add Blood Record</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form action="{{ route('blood-donations.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Donor Name</label>
                        <input type="text" name="donor_name" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Blood Type</label>
                        <select name="blood_type" class="w-full border rounded p-2" required>
                            <option value="">Select Blood Type</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Bags</label>
                        <input type="number" name="bags" class="w-full border rounded p-2" min="1" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Status</label>
                        <select name="status" class="w-full border rounded p-2" required>
                            <option value="available">Available</option>
                            <option value="used">Used</option>
                            <option value="expired">Expired</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Donation Date</label>
                        <input type="date" name="donation_date" class="w-full border rounded p-2" required>
                    </div>

                    <button type="submit" class="btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>