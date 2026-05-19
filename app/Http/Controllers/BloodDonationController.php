<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Illuminate\Http\Request;

class BloodDonationController extends Controller
{
    public function index()
    {
        $bloodDonations = BloodDonation::latest()->paginate(10);
        return view('blood_donations.index', compact('bloodDonations'));
    }

    public function create()
    {
        return view('blood_donations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|string|max:5',
            'bags' => 'required|integer|min:1',
            'status' => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
        ]);

        BloodDonation::create($request->all());

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record added successfully.');
    }

    public function show(BloodDonation $bloodDonation)
    {
        return view('blood_donations.show', compact('bloodDonation'));
    }

    public function edit(BloodDonation $bloodDonation)
    {
        return view('blood_donations.edit', compact('bloodDonation'));
    }

    public function update(Request $request, BloodDonation $bloodDonation)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|string|max:5',
            'bags' => 'required|integer|min:1',
            'status' => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
        ]);

        $bloodDonation->update($request->all());

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record updated successfully.');
    }

    public function destroy(BloodDonation $bloodDonation)
    {
        $bloodDonation->delete();

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record deleted successfully.');
    }
}
