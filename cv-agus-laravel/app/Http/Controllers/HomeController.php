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
        $validated = $request->validate([
            'q' => 'nullable|string|max:100',
        ]);

        $raw = trim((string) ($validated['q'] ?? ''));
        if ($raw === '') {
            return response()->json(['courses' => [], 'publications' => [], 'pkmProjects' => []]);
        }

        $query = addcslashes($raw, '%_\\');

        $courses = Course::where('title', 'like', "%{$query}%")
            ->orWhere('code', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(25)
            ->get();

        $publications = Publication::where('title', 'like', "%{$query}%")
            ->orWhere('abstract', 'like', "%{$query}%")
            ->orWhere('journal_or_conference', 'like', "%{$query}%")
            ->limit(25)
            ->get();

        $pkmProjects = PkmProject::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('location', 'like', "%{$query}%")
            ->limit(25)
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
        // Anti-bot honeypot field: silent accept for bots without sending email
        if (filled($request->input('website'))) {
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Pesan berhasil dikirim!']);
            }
            return back()->with('success', 'Pesan berhasil dikirim!');
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email:rfc|max:180',
            'category' => 'nullable|string|max:100',
            'subject' => 'required|string|min:3|max:180',
            'message' => 'required|string|min:5|max:3000',
        ]);

        // Sanitize header-injectable newlines & strip raw HTML tags
        $cleanName = trim(preg_replace('/[\r\n]+/', ' ', strip_tags($validated['name'])));
        $cleanSubject = trim(preg_replace('/[\r\n]+/', ' ', strip_tags($validated['subject'])));
        $cleanCategory = trim(preg_replace('/[\r\n]+/', ' ', strip_tags((string) ($validated['category'] ?? 'Umum'))));
        $cleanMessage = trim(strip_tags($validated['message']));
        $recipient = env('CONTACT_TO_EMAIL', 'agus48@polsri.ac.id');

        $body = "Pesan Baru dari Website agus.portal-egn.com\n"
            . "Nama     : {$cleanName}\n"
            . "Email    : {$validated['email']}\n"
            . "Kategori : {$cleanCategory}\n"
            . "Subjek   : {$cleanSubject}\n\n"
            . $cleanMessage;

        try {
            \Mail::raw($body, function ($mail) use ($validated, $cleanName, $cleanSubject, $recipient) {
                $mail->to($recipient)
                    ->replyTo($validated['email'], $cleanName)
                    ->subject("[Portal Agus] {$cleanSubject}");
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Contact mail delivery failed: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dikirim! Pak Agus akan merespons dalam 1–2 hari kerja.',
            ]);
        }

        return back()->with('success', 'Pesan berhasil dikirim! Saya akan menghubungi Anda segera.');
    }
}
