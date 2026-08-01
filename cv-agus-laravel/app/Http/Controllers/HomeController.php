<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Course;
use App\Models\Publication;
use App\Models\BookHki;
use App\Models\PkmProject;
use App\Models\Certification;
use App\Models\Award;
use App\Models\Organization;
use App\Models\WorkExperience;
use App\Models\Project;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $courses = Course::orderBy('semester')->get();
        $publications = Publication::orderBy('year', 'desc')->get();
        $booksAndHKI = BookHki::orderBy('year', 'desc')->get();
        $pkmProjects = PkmProject::orderBy('year', 'desc')->get();
        $certifications = Certification::orderBy('year', 'desc')->get();
        $awards = Award::orderBy('year', 'desc')->get();
        $organizations = Organization::all();

        return view('pages.home', compact(
            'profile',
            'courses',
            'publications',
            'booksAndHKI',
            'pkmProjects',
            'certifications',
            'awards',
            'organizations'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $courses = Course::where('title', 'like', "%{$query}%")
            ->orWhere('code', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();

        $publications = Publication::where('title', 'like', "%{$query}%")
            ->orWhere('abstract', 'like', "%{$query}%")
            ->orWhere('journal_or_conference', 'like', "%{$query}%")
            ->get();

        $pkmProjects = PkmProject::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('location', 'like', "%{$query}%")
            ->get();

        return response()->json([
            'courses' => $courses,
            'publications' => $publications,
            'pkmProjects' => $pkmProjects,
        ]);
    }

    public function downloadCv()
    {
        $profile = Profile::first();
        $courses = Course::orderBy('semester')->get();
        $publications = Publication::orderBy('year', 'desc')->get();
        $pkmProjects = PkmProject::orderBy('year', 'desc')->get();
        $certifications = Certification::orderBy('year', 'desc')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.cv', compact(
            'profile',
            'courses',
            'publications',
            'pkmProjects',
            'certifications'
        ));

        return $pdf->download('cv-agus-setiawan.pdf');
    }

    /**
     * Generate a dark-themed PDF matching the frontend design,
     * including ALL available data sections.
     */
    public function downloadCvDark()
    {
        $profile = Profile::first();
        $courses = Course::orderBy('semester')->get();
        $publications = Publication::orderBy('year', 'desc')->get();
        $pkmProjects = PkmProject::orderBy('year', 'desc')->get();
        $certifications = Certification::orderBy('year', 'desc')->get();
        $booksAndHKI = BookHki::orderBy('year', 'desc')->get();
        $awards = Award::orderBy('year', 'desc')->get();
        $organizations = Organization::orderBy('period')->get();
        $workExperiences = WorkExperience::orderBy('start_date', 'desc')->get();
        $projects = Project::orderBy('sort_order')->orderBy('year', 'desc')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.cv-dark', compact(
            'profile',
            'courses',
            'publications',
            'pkmProjects',
            'certifications',
            'booksAndHKI',
            'awards',
            'organizations',
            'workExperiences',
            'projects'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('CV-Agus-Setiawan.pdf');
    }

    public function contact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Send email or store contact message
        // For now, we'll just return a success response
        \Mail::raw($validated['message'], function ($mail) use ($validated) {
            $mail->to('agus.setiawan@polsri.ac.id')
                ->subject($validated['subject'])
                ->from($validated['email'], $validated['name']);
        });

        return back()->with('success', 'Pesan berhasil dikirim! Saya akan menghubungi Anda segera.');
    }
}
