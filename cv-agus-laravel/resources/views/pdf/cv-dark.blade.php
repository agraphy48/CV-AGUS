<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $profile->name ?? 'Agus Setiawan' }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #e2e8f0;
            background: #020617;
        }
        h1 { font-size: 20px; margin: 0 0 2px; color: #ffffff; }
        h2 {
            font-size: 13px;
            color: #fbbf24;
            border-bottom: 1px solid #334155;
            padding-bottom: 4px;
            margin: 16px 0 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        h3 { font-size: 11px; margin: 6px 0 2px; color: #ffffff; }
        .header { border-bottom: 1px solid #334155; padding-bottom: 12px; margin-bottom: 12px; }
        .header .sub { color: #fbbf24; font-weight: bold; font-size: 12px; }
        .header .meta { color: #94a3b8; font-size: 9px; margin-top: 2px; }
        .section { margin-bottom: 10px; }
        .item {
            margin-bottom: 7px;
            padding: 6px 8px;
            border: 1px solid #1e293b;
            border-left: 3px solid #f59e0b;
            background: #0f172a;
            border-radius: 4px;
        }
        .item-title { font-weight: bold; color: #ffffff; }
        .item-meta { font-size: 8.5px; color: #94a3b8; }
        .item-desc { font-size: 9px; color: #cbd5e1; margin-top: 2px; }
        .badge {
            display: inline-block;
            padding: 1px 6px;
            border-radius: 999px;
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            font-size: 8px;
            margin-right: 4px;
        }
        ul { margin: 3px 0; padding-left: 14px; }
        li { margin-bottom: 2px; color: #cbd5e1; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin: 6px 0; }
        th, td { padding: 4px 6px; text-align: left; border-bottom: 1px solid #1e293b; font-size: 9px; }
        th { background: #1e293b; font-weight: bold; color: #fbbf24; }
        td { color: #cbd5e1; }
        .info-table td:first-child { width: 130px; color: #94a3b8; }
        .footer { text-align: center; color: #475569; font-size: 8px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $profile->front_degree ? $profile->front_degree.' ' : '' }}{{ $profile->name }}, {{ $profile->degree }}</h1>
        <div class="sub">{{ $profile->title }} • {{ $profile->institution }}</div>
        <div class="meta">NIDN: {{ $profile->nidn }} | NIP: {{ $profile->nip }} | Jabatan: {{ $profile->functional_rank }} ({{ $profile->employment_status }})</div>
        <div class="meta">Email: {{ $profile->email }} | Lokasi: Kampus POLSRI Palembang</div>
    </div>

    <div class="section">
        <h2>I. Ringkasan Kualifikasi Akademik</h2>
        <p style="color:#cbd5e1; margin:0">{{ $profile->bio }}</p>
    </div>

    @if(count($workExperiences) > 0)
    <div class="section">
        <h2>II. Pengalaman Profesional</h2>
        @foreach($workExperiences as $w)
        <div class="item">
            <div class="item-title">{{ $w->position }} — {{ $w->company }}</div>
            <div class="item-meta">
                {{ $w->start_date }} - {{ $w->is_current ? 'Sekarang' : $w->end_date }}
                @if($w->location) • {{ $w->location }} @endif
                @if($w->type) • <span class="badge">{{ $w->type }}</span> @endif
            </div>
            @if($w->description)<div class="item-desc">{{ $w->description }}</div>@endif
            @if(is_array($w->achievements) && count($w->achievements) > 0)
            <ul>
                @foreach($w->achievements as $a)<li>{{ $a }}</li>@endforeach
            </ul>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    @if(count($projects) > 0)
    <div class="section">
        <h2>III. Proyek yang Dikerjakan</h2>
        @foreach($projects as $p)
        <div class="item">
            <div class="item-title">{{ $p->title }}
                @if($p->status)<span class="badge">{{ $p->status }}</span>@endif
                @if($p->year)<span class="badge">{{ $p->year }}</span>@endif
            </div>
            @if($p->client)<div class="item-meta">Klien: {{ $p->client }}</div>@endif
            @if($p->description)<div class="item-desc">{{ $p->description }}</div>@endif
            @if(is_array($p->tech_stack) && count($p->tech_stack) > 0)
            <div class="item-meta">Teknologi: {{ implode(', ', $p->tech_stack) }}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    <div class="section">
        <h2>IV. Riwayat Pendidikan Formal</h2>
        <div class="item">
            <div class="item-title">S2 — Magister Ilmu Komputer (M.Kom.)</div>
            <div class="item-meta">Universitas Bina Darma Palembang (Fokus: Data Mining &amp; SI) • 2014 - 2016</div>
        </div>
        <div class="item">
            <div class="item-title">S1 — Teknik Informatika (S.Kom.)</div>
            <div class="item-meta">Universitas Sriwijaya (Fokus: Basis Data Relasional) • 2007 - 2011</div>
        </div>
    </div>

    @if(count($courses) > 0)
    <div class="section">
        <h2>V. Pengampu Mata Kuliah</h2>
        <table>
            <tr><th>Kode</th><th>Mata Kuliah</th><th>Semester</th><th>SKS</th><th>Program</th></tr>
            @foreach($courses as $c)
            <tr>
                <td>{{ $c->code }}</td>
                <td>{{ $c->title }}</td>
                <td>{{ $c->semester }}</td>
                <td>{{ $c->sks }}</td>
                <td>{{ $c->program }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    @if(count($publications) > 0)
    <div class="section">
        <h2>VI. Publikasi Ilmiah</h2>
        @foreach($publications as $pub)
        <div class="item">
            <div class="item-title">{{ $pub->title }} <span class="badge">{{ $pub->indexation }}</span></div>
            <div class="item-meta">
                {{ is_array($pub->authors) ? implode(', ', $pub->authors) : $pub->authors }} ({{ $pub->year }}) • {{ $pub->journal_or_conference }}
            </div>
        </div>
        @endforeach
    </div>
    @endif

    @if(count($pkmProjects) > 0)
    <div class="section">
        <h2>VII. Pengabdian kepada Masyarakat</h2>
        @foreach($pkmProjects as $pkm)
        <div class="item">
            <div class="item-title">{{ $pkm->title }} <span class="badge">{{ $pkm->year }}</span></div>
            <div class="item-meta">{{ $pkm->location }} | Mitra: {{ $pkm->partner }}</div>
            <div class="item-meta">{{ $pkm->target_community }}</div>
        </div>
        @endforeach
    </div>
    @endif

    @if(count($certifications) > 0)
    <div class="section">
        <h2>VIII. Sertifikasi</h2>
        @foreach($certifications as $cert)
        <div class="item">
            <div class="item-title">{{ $cert->title }}</div>
            <div class="item-meta">{{ $cert->issuer }} ({{ $cert->year }})</div>
        </div>
        @endforeach
    </div>
    @endif

    @if(count($booksAndHKI) > 0)
    <div class="section">
        <h2>IX. Buku &amp; HKI</h2>
        @foreach($booksAndHKI as $b)
        <div class="item">
            <div class="item-title">{{ $b->title }} <span class="badge">{{ $b->type }}</span></div>
            <div class="item-meta">{{ $b->publisher_or_agency }}{{ $b->registration_number ? ' • ' . $b->registration_number : '' }} ({{ $b->year }})</div>
        </div>
        @endforeach
    </div>
    @endif

    @if(count($awards) > 0)
    <div class="section">
        <h2>X. Penghargaan</h2>
        @foreach($awards as $a)
        <div class="item">
            <div class="item-title">{{ $a->title }} <span class="badge">{{ $a->year }}</span></div>
            <div class="item-meta">{{ $a->event }} | Pemberi: {{ $a->issuer }}</div>
        </div>
        @endforeach
    </div>
    @endif

    @if(count($organizations) > 0)
    <div class="section">
        <h2>XI. Organisasi &amp; Keanggotaan Profesi</h2>
        <ul>
            @foreach($organizations as $o)
            <li><strong>{{ $o->role }}</strong> — {{ $o->organization_name }} ({{ $o->period }})</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="footer">CV ini dibuat secara otomatis dari sistem portofolio akademik Agus Setiawan.</div>
</body>
</html>
