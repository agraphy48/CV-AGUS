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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $stats = [
            'courses' => Course::count(),
            'publications' => Publication::count(),
            'pkmProjects' => PkmProject::count(),
            'certifications' => Certification::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // Profile Management
    public function editProfile()
    {
        $profile = Profile::first();
        return view('admin.profile.edit', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'degree' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'study_program' => 'required|string|max:255',
            'nidn' => 'required|string|max:20',
            'nip' => 'required|string|max:30',
            'functional_rank' => 'required|string|max:100',
            'kum_points' => 'required|integer',
            'employment_status' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'office_location' => 'required|string',
            'bio' => 'required|string',
            'citations' => 'required|integer',
            'h_index' => 'required|integer',
            'i10_index' => 'required|integer',
            'sinta_score_3yr' => 'required|numeric',
            'sinta_score_overall' => 'required|numeric',
            'google_scholar' => 'nullable|url',
            'sinta' => 'nullable|url',
            'scopus' => 'nullable|url',
            'orcid' => 'nullable|url',
            'research_gate' => 'nullable|url',
            'avatar_url' => 'nullable|url',
            'hero_image_url' => 'nullable|url',
            'status_badge' => 'required|string|max:255',
            'academic_year' => 'required|string|max:20',
        ]);

        $profile = Profile::first();
        $profile->update($validated);

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    // Courses CRUD
    public function courses()
    {
        $courses = Course::orderBy('semester')->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function createCourse()
    {
        return view('admin.courses.create');
    }

    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses',
            'title' => 'required|string|max:255',
            'english_title' => 'required|string|max:255',
            'semester' => 'required|integer|min:1|max:14',
            'sks' => 'required|integer|min:1|max:6',
            'category' => 'required|in:Teori,Praktikum,Teori & Praktikum',
            'program' => 'required|string|max:255',
            'description' => 'required|string',
            'learning_outcomes' => 'required|json',
            'syllabus' => 'required|json',
            'recommended_textbooks' => 'required|json',
            'icon_name' => 'required|string|max:100',
        ]);

        Course::create($validated);

        return redirect()->route('admin.courses')
            ->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    public function editCourse(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function updateCourse(Request $request, Course $course)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses,code,' . $course->id,
            'title' => 'required|string|max:255',
            'english_title' => 'required|string|max:255',
            'semester' => 'required|integer|min:1|max:14',
            'sks' => 'required|integer|min:1|max:6',
            'category' => 'required|in:Teori,Praktikum,Teori & Praktikum',
            'program' => 'required|string|max:255',
            'description' => 'required|string',
            'learning_outcomes' => 'required|json',
            'syllabus' => 'required|json',
            'recommended_textbooks' => 'required|json',
            'icon_name' => 'required|string|max:100',
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses')
            ->with('success', 'Mata kuliah berhasil diperbarui!');
    }

    public function deleteCourse(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses')
            ->with('success', 'Mata kuliah berhasil dihapus!');
    }

    // Publications CRUD
    public function publications()
    {
        $publications = Publication::orderBy('year', 'desc')->get();
        return view('admin.publications.index', compact('publications'));
    }

    public function createPublication()
    {
        return view('admin.publications.create');
    }

    public function storePublication(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'authors' => 'required|json',
            'year' => 'required|integer|min:2000|max:2099',
            'journal_or_conference' => 'required|string|max:500',
            'publisher' => 'nullable|string|max:255',
            'type' => 'required|in:Jurnal,Prosiding,Buku,HKI',
            'indexation' => 'required|in:Scopus,SINTA 1,SINTA 2,SINTA 3,SINTA 4,SINTA 5,Unindexed',
            'doi' => 'nullable|string|max:255',
            'url' => 'nullable|url',
            'citation_count' => 'required|integer|min:0',
            'abstract' => 'required|string',
            'keywords' => 'required|json',
        ]);

        Publication::create($validated);

        return redirect()->route('admin.publications')
            ->with('success', 'Publikasi berhasil ditambahkan!');
    }

    public function editPublication(Publication $publication)
    {
        return view('admin.publications.edit', compact('publication'));
    }

    public function updatePublication(Request $request, Publication $publication)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'authors' => 'required|json',
            'year' => 'required|integer|min:2000|max:2099',
            'journal_or_conference' => 'required|string|max:500',
            'publisher' => 'nullable|string|max:255',
            'type' => 'required|in:Jurnal,Prosiding,Buku,HKI',
            'indexation' => 'required|in:Scopus,SINTA 1,SINTA 2,SINTA 3,SINTA 4,SINTA 5,Unindexed',
            'doi' => 'nullable|string|max:255',
            'url' => 'nullable|url',
            'citation_count' => 'required|integer|min:0',
            'abstract' => 'required|string',
            'keywords' => 'required|json',
        ]);

        $publication->update($validated);

        return redirect()->route('admin.publications')
            ->with('success', 'Publikasi berhasil diperbarui!');
    }

    public function deletePublication(Publication $publication)
    {
        $publication->delete();
        return redirect()->route('admin.publications')
            ->with('success', 'Publikasi berhasil dihapus!');
    }

    // PKM Projects CRUD
    public function pkmProjects()
    {
        $pkmProjects = PkmProject::orderBy('year', 'desc')->get();
        return view('admin.pkm.index', compact('pkmProjects'));
    }

    public function createPkmProject()
    {
        return view('admin.pkm.create');
    }

    public function storePkmProject(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'year' => 'required|integer|min:2000|max:2099',
            'location' => 'required|string|max:255',
            'target_community' => 'required|string|max:255',
            'partner' => 'required|string|max:255',
            'description' => 'required|string',
            'outcomes' => 'required|json',
            'image_url' => 'nullable|string|max:500',
            'funding_source' => 'nullable|string|max:255',
        ]);

        PkmProject::create($validated);

        return redirect()->route('admin.pkm')
            ->with('success', 'Proyek PkM berhasil ditambahkan!');
    }

    public function editPkmProject(PkmProject $pkmProject)
    {
        return view('admin.pkm.edit', compact('pkmProject'));
    }

    public function updatePkmProject(Request $request, PkmProject $pkmProject)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'year' => 'required|integer|min:2000|max:2099',
            'location' => 'required|string|max:255',
            'target_community' => 'required|string|max:255',
            'partner' => 'required|string|max:255',
            'description' => 'required|string',
            'outcomes' => 'required|json',
            'image_url' => 'nullable|string|max:500',
            'funding_source' => 'nullable|string|max:255',
        ]);

        $pkmProject->update($validated);

        return redirect()->route('admin.pkm')
            ->with('success', 'Proyek PkM berhasil diperbarui!');
    }

    public function deletePkmProject(PkmProject $pkmProject)
    {
        $pkmProject->delete();
        return redirect()->route('admin.pkm')
            ->with('success', 'Proyek PkM berhasil dihapus!');
    }

    // Certifications CRUD
    public function certifications()
    {
        $certifications = Certification::orderBy('year', 'desc')->get();
        return view('admin.certifications.index', compact('certifications'));
    }

    public function storeCertification(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'issuer' => 'required|string|max:255',
            'year' => 'required|integer|min:2000|max:2099',
            'valid_until' => 'nullable|string|max:10',
            'certificate_no' => 'nullable|string|max:100',
            'type' => 'required|in:Profesi,Pendidik,Teknis',
            'icon' => 'required|string|max:100',
        ]);

        Certification::create($validated);

        return redirect()->route('admin.certifications')
            ->with('success', 'Sertifikasi berhasil ditambahkan!');
    }

    public function deleteCertification(Certification $certification)
    {
        $certification->delete();
        return redirect()->route('admin.certifications')
            ->with('success', 'Sertifikasi berhasil dihapus!');
    }

    // Awards CRUD
    public function awards()
    {
        $awards = Award::orderBy('year', 'desc')->get();
        return view('admin.awards.index', compact('awards'));
    }

    public function storeAward(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'event' => 'required|string|max:500',
            'issuer' => 'required|string|max:255',
            'year' => 'required|integer|min:2000|max:2099',
            'category' => 'required|string|max:255',
        ]);

        Award::create($validated);

        return redirect()->route('admin.awards')
            ->with('success', 'Penghargaan berhasil ditambahkan!');
    }

    public function deleteAward(Award $award)
    {
        $award->delete();
        return redirect()->route('admin.awards')
            ->with('success', 'Penghargaan berhasil dihapus!');
    }

    // Organizations CRUD
    public function organizations()
    {
        $organizations = Organization::all();
        return view('admin.organizations.index', compact('organizations'));
    }

    public function storeOrganization(Request $request)
    {
        $validated = $request->validate([
            'role' => 'required|string|max:255',
            'organization_name' => 'required|string|max:500',
            'period' => 'required|string|max:50',
            'level' => 'required|in:Nasional,Internasional,Institusi',
        ]);

        Organization::create($validated);

        return redirect()->route('admin.organizations')
            ->with('success', 'Organisasi berhasil ditambahkan!');
    }

    public function deleteOrganization(Organization $organization)
    {
        $organization->delete();
        return redirect()->route('admin.organizations')
            ->with('success', 'Organisasi berhasil dihapus!');
    }

    // Books & HKI CRUD
    public function books()
    {
        $books = BookHki::orderBy('year', 'desc')->get();
        return view('admin.books.index', compact('books'));
    }

    public function storeBook(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:Buku Ajar,Buku Referensi,Hak Cipta HKI,Paten',
            'title' => 'required|string|max:500',
            'year' => 'required|integer|min:2000|max:2099',
            'registration_number' => 'nullable|string|max:100',
            'publisher_or_agency' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'nullable|url',
        ]);

        BookHki::create($validated);

        return redirect()->route('admin.books')
            ->with('success', 'Buku/HKI berhasil ditambahkan!');
    }

    public function deleteBook(BookHki $bookHki)
    {
        $bookHki->delete();
        return redirect()->route('admin.books')
            ->with('success', 'Buku/HKI berhasil dihapus!');
    }
}
