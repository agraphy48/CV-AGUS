<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $profile->name ?? 'Agus Setiawan' }}</title>
    <style>
        @page { margin: 2cm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; line-height: 1.5; color: #333; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 14px; color: #1a56db; border-bottom: 2px solid #1a56db; padding-bottom: 4px; margin-top: 20px; }
        h3 { font-size: 12px; margin: 8px 0 4px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header p { margin: 2px 0; color: #666; }
        .section { margin-bottom: 16px; }
        .item { margin-bottom: 8px; padding-left: 8px; border-left: 2px solid #e5e7eb; }
        .item-title { font-weight: bold; }
        .item-meta { font-size: 10px; color: #666; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        table { width: 100%; border-collapse: collapse; margin: 8px 0; }
        th, td { padding: 4px 6px; text-align: left; border-bottom: 1px solid #e5e7eb; font-size: 10px; }
        th { background: #f3f4f6; font-weight: bold; }
        .info-table td:first-child { width: 120px; color: #666; }
        ul { margin: 4px 0; padding-left: 16px; }
        li { margin-bottom: 2px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $profile->front_degree ? $profile->front_degree.' ' : '' }}{{ $profile->name }}</h1>
        <p>{{ $profile->degree }} • {{ $profile->title }}</p>
        <p>{{ $profile->institution }} | {{ $profile->email }} | NIDN: {{ $profile->nidn }}</p>
    </div>

    <h2>Profil</h2>
    <table class="info-table">
        <tr><td>Nama</td><td>{{ $profile->front_degree ? $profile->front_degree.' ' : '' }}{{ $profile->name }}, {{ $profile->degree }}</td></tr>
        <tr><td>NIDN</td><td>{{ $profile->nidn }}</td></tr>
        <tr><td>NIP</td><td>{{ $profile->nip }}</td></tr>
        <tr><td>Jabatan Fungsional</td><td>{{ $profile->functional_rank }}</td></tr>
        <tr><td>Status</td><td>{{ $profile->employment_status }}</td></tr>
        <tr><td>Institusi</td><td>{{ $profile->institution }}</td></tr>
        <tr><td>Program Studi</td><td>{{ $profile->study_program }}</td></tr>
        <tr><td>Email</td><td>{{ $profile->email }}</td></tr>
    </table>

    <p style="margin-top: 8px;">{{ $profile->bio }}</p>

    <h2>Scholar Metrics</h2>
    <table>
        <tr>
            <th>Sitasi</th>
            <th>H-Index</th>
            <th>i10-Index</th>
            <th>SINTA 3 Thn</th>
            <th>SINTA Overall</th>
        </tr>
        <tr>
            <td>{{ $profile->citations ?? 0 }}</td>
            <td>{{ $profile->h_index ?? 0 }}</td>
            <td>{{ $profile->i10_index ?? 0 }}</td>
            <td>{{ $profile->sinta_score_3yr ?? 0 }}</td>
            <td>{{ $profile->sinta_score_overall ?? 0 }}</td>
        </tr>
    </table>

    @if(count($courses) > 0)
    <h2>Pengajaran (Mata Kuliah)</h2>
    <table>
        <tr><th>Kode</th><th>Mata Kuliah</th><th>Semester</th><th>SKS</th><th>Kategori</th></tr>
        @foreach($courses as $course)
        <tr>
            <td>{{ $course->code }}</td>
            <td>{{ $course->title }}</td>
            <td>{{ $course->semester }}</td>
            <td>{{ $course->sks }}</td>
            <td>{{ $course->category }}</td>
        </tr>
        @endforeach
    </table>
    @endif

    @if(count($publications) > 0)
    <h2>Penelitian & Publikasi</h2>
    @foreach($publications as $pub)
    <div class="item">
        <div class="item-title">{{ $pub->title }}</div>
        <div class="item-meta">{{ is_array($pub->authors) ? implode(', ', $pub->authors) : $pub->authors }} ({{ $pub->year }})</div>
        <div class="item-meta">{{ $pub->journal_or_conference }} | {{ $pub->indexation }} | Sitasi: {{ $pub->citation_count }}</div>
    </div>
    @endforeach
    @endif

    @if(count($pkmProjects) > 0)
    <h2>Pengabdian kepada Masyarakat</h2>
    @foreach($pkmProjects as $pkm)
    <div class="item">
        <div class="item-title">{{ $pkm->title }}</div>
        <div class="item-meta">{{ $pkm->year }} | {{ $pkm->location }} | Mitra: {{ $pkm->partner }}</div>
        <div class="item-meta">{{ $pkm->target_community }}</div>
    </div>
    @endforeach
    @endif

    @if(count($certifications) > 0)
    <h2>Sertifikasi</h2>
    @foreach($certifications as $cert)
    <div class="item">
        <div class="item-title">{{ $cert->title }}</div>
        <div class="item-meta">{{ $cert->issuer }} ({{ $cert->year }})</div>
    </div>
    @endforeach
    @endif

    <p style="text-align: center; color: #999; font-size: 9px; margin-top: 30px;">
        CV ini dibuat secara otomatis dari sistem portofolio akademik.<br>
    </p>
</body>
</html>
