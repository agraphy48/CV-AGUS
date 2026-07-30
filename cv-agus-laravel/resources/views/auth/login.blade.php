<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Admin CV Agus Setiawan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#020617;color:#e2e8f0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1rem}
        .orb{position:fixed;pointer-events:none;border-radius:50%;filter:blur(100px)}
        .orb-1{width:400px;height:400px;background:rgba(245,158,11,.12);top:-100px;right:-100px}
        .orb-2{width:350px;height:350px;background:rgba(217,119,6,.08);bottom:-120px;left:-120px}
        .card{position:relative;width:100%;max-width:420px;background:rgba(15,23,42,.85);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.08);border-radius:1.5rem;padding:2.5rem 2rem;box-shadow:0 25px 50px -12px rgba(0,0,0,.5)}
        .logo{margin:0 auto 1.5rem;width:56px;height:56px;border-radius:1rem;background:linear-gradient(135deg,rgba(245,158,11,.2),rgba(217,119,6,.2));border:1px solid rgba(245,158,11,.3);display:flex;align-items:center;justify-content:center}
        .logo svg{width:26px;height:26px;color:#fbbf24}
        h1{text-align:center;font-size:1.25rem;font-weight:700;color:#fff;margin-bottom:.25rem}
        .sub{text-align:center;font-size:.8rem;color:#64748b;margin-bottom:1.5rem}
        .badge{display:inline-flex;align-items:center;gap:.4rem;padding:.35rem .85rem;border-radius:999px;background:rgba(30,41,59,.6);border:1px solid rgba(51,65,85,.5);font-size:.7rem;color:#cbd5e1;margin:0 auto 1.5rem;width:fit-content}
        .badge svg{width:12px;height:12px;color:#fbbf24}
        label{display:block;font-size:.75rem;font-weight:500;color:#cbd5e1;margin-bottom:.35rem}
        .input-group{position:relative;margin-bottom:1rem}
        .input-group .icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:#475569;pointer-events:none}
        input{width:100%;padding:.65rem .85rem .65rem 2.4rem;border-radius:.75rem;background:rgba(2,6,23,.8);border:1px solid rgba(51,65,85,.7);color:#fff;font-size:.85rem;outline:none;transition:border-color .2s,box-shadow .2s}
        input:focus{border-color:rgba(245,158,11,.5);box-shadow:0 0 0 2px rgba(245,158,11,.15)}
        input::placeholder{color:#475569}
        .error-box{display:flex;align-items:flex-start;gap:.6rem;padding:.7rem;border-radius:.75rem;background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);margin-bottom:1rem}
        .error-box svg{width:14px;height:14px;color:#f87171;margin-top:2px;flex-shrink:0}
        .error-box p{font-size:.78rem;color:#fca5a5}
        button{width:100%;padding:.7rem;border:none;border-radius:.75rem;background:linear-gradient(135deg,#f59e0b,#d97706);color:#020617;font-weight:700;font-size:.85rem;cursor:pointer;transition:all .2s;box-shadow:0 4px 14px rgba(245,158,11,.25)}
        button:hover{background:linear-gradient(135deg,#fbbf24,#f59e0b);box-shadow:0 6px 20px rgba(245,158,11,.4);transform:translateY(-1px)}
        button:active{transform:translateY(0)}
        button:disabled{opacity:.5;cursor:not-allowed;transform:none}
        .footer{text-align:center;margin-top:1.5rem;font-size:.7rem;color:#475569}
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="card">
        <div class="logo">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
        </div>
        <h1>Selamat Datang</h1>
        <p class="sub">Panel administrasi dosen</p>
        <div class="badge">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Manajemen Informatika POLSRI
        </div>

        @if ($errors->any())
            <div class="error-box">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <div>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <label for="email">Email</label>
            <div class="input-group">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@polsri.ac.id">
            </div>

            <label for="password">Password</label>
            <div class="input-group">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                <input type="password" id="password" name="password" required placeholder="password">
            </div>

            <button type="submit">Masuk ke Dashboard</button>
        </form>

        <p class="footer">Kembali ke <a href="http://localhost:3001" style="color:#fbbf24;text-decoration:none">beranda</a></p>
    </div>
</body>
</html>