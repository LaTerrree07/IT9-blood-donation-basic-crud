<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Barryvdh\DomPDF\Facade\Pdf;

class BloodReportController extends Controller
{
    public function index()
    {
        $bloodDonations = BloodDonation::all();

        $totalDonationRecords = $bloodDonations->count();
        $totalAvailableBloodBags = $bloodDonations->where('status', 'available')->sum('bags');
        $totalUsedBloodBags = $bloodDonations->where('status', 'used')->sum('bags');
        $totalExpiredBloodBags = $bloodDonations->where('status', 'expired')->sum('bags');

        $bloodSummary = BloodDonation::select('blood_type')
            ->selectRaw('SUM(bags) as total_bags')
            ->selectRaw("SUM(CASE WHEN status = 'available' THEN bags ELSE 0 END) as available_bags")
            ->selectRaw("SUM(CASE WHEN status = 'used' THEN bags ELSE 0 END) as used_bags")
            ->selectRaw("SUM(CASE WHEN status = 'expired' THEN bags ELSE 0 END) as expired_bags")
            ->groupBy('blood_type')
            ->get();

        return view('blood_reports.index', compact(
            'totalDonationRecords',
            'totalAvailableBloodBags',
            'totalUsedBloodBags',
            'totalExpiredBloodBags',
            'bloodSummary',
            'bloodDonations'
        ));
    }

    public function exportPdf()
    {
        $bloodDonations = BloodDonation::all();

        $totalDonationRecords = $bloodDonations->count();
        $totalAvailableBloodBags = $bloodDonations->where('status', 'available')->sum('bags');
        $totalUsedBloodBags = $bloodDonations->where('status', 'used')->sum('bags');
        $totalExpiredBloodBags = $bloodDonations->where('status', 'expired')->sum('bags');

        $bloodSummary = BloodDonation::select('blood_type')
            ->selectRaw('SUM(bags) as total_bags')
            ->selectRaw("SUM(CASE WHEN status = 'available' THEN bags ELSE 0 END) as available_bags")
            ->selectRaw("SUM(CASE WHEN status = 'used' THEN bags ELSE 0 END) as used_bags")
            ->selectRaw("SUM(CASE WHEN status = 'expired' THEN bags ELSE 0 END) as expired_bags")
            ->groupBy('blood_type')
            ->get();

        $pdf = Pdf::loadView('blood_reports.pdf', compact(
            'totalDonationRecords',
            'totalAvailableBloodBags',
            'totalUsedBloodBags',
            'totalExpiredBloodBags',
            'bloodSummary',
            'bloodDonations'
        ));

        return $pdf->download('blood_report.pdf');
    }
}
