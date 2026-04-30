<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Saya</title>

<link rel="stylesheet" href="{{ asset('assets/vendor/fonts/materialdesignicons.css') }}">

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 25px;
    overflow: hidden;
    background: #020617;
}

/* BACKGROUND */
.bg-layer {
    position: fixed;
    inset: 0;
    overflow: hidden;
    z-index: 0;
    background: linear-gradient(135deg, #020617, #0f172a, #1e1b4b, #312e81);
}

.mouse-glow {
    position: fixed;
    width: 420px;
    height: 420px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(96,165,250,.35), rgba(168,85,247,.18), transparent 70%);
    pointer-events: none;
    transform: translate(-50%, -50%);
    filter: blur(20px);
    z-index: 1;
}

.wave {
    position: absolute;
    width: 160%;
    height: 280px;
    left: -30%;
    border-radius: 50%;
    filter: blur(2px);
    animation: waveMove 14s ease-in-out infinite alternate;
}

.wave-1 {
    bottom: 5%;
    background: linear-gradient(90deg, transparent, #2563eb, #7c3aed, transparent);
    opacity: .35;
}

.wave-2 {
    bottom: 26%;
    background: linear-gradient(90deg, transparent, #1d4ed8, #a21caf, transparent);
    opacity: .25;
    animation-duration: 18s;
}

.wave-3 {
    top: 8%;
    background: linear-gradient(90deg, transparent, #0ea5e9, #581c87, transparent);
    opacity: .18;
    animation-duration: 22s;
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(8px);
    opacity: .45;
    animation: floatOrb 10s ease-in-out infinite alternate;
}

.orb-1 {
    width: 80px;
    height: 80px;
    background: #2563eb;
    top: 18%;
    left: 12%;
}

.orb-2 {
    width: 120px;
    height: 120px;
    background: #9333ea;
    right: 10%;
    bottom: 18%;
    animation-delay: 2s;
}

.orb-3 {
    width: 55px;
    height: 55px;
    background: #38bdf8;
    right: 25%;
    top: 15%;
    animation-delay: 4s;
}

@keyframes waveMove {
    0% { transform: translateX(-90px) rotate(0deg) scaleY(1); }
    50% { transform: translateX(90px) rotate(4deg) scaleY(1.2); }
    100% { transform: translateX(-40px) rotate(-3deg) scaleY(.95); }
}

@keyframes floatOrb {
    from { transform: translateY(0) translateX(0) scale(1); }
    to { transform: translateY(-40px) translateX(35px) scale(1.15); }
}

/* MAIN CARD */
.page-card {
    width: 1120px;
    max-width: 100%;
    height: 86vh;
    position: relative;
    z-index: 2;
    background: rgba(242, 243, 248, 0.98);
    border-radius: 30px;
    overflow: hidden;
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    border: 1px solid rgba(255,255,255,.35);
    box-shadow:
        0 35px 100px rgba(0,0,0,.55),
        inset 0 1px 0 rgba(255,255,255,.4);
    transition: transform .15s ease, box-shadow .25s ease;
    transform-style: preserve-3d;
}

.page-card:hover {
    box-shadow:
        0 45px 120px rgba(0,0,0,.65),
        0 0 45px rgba(99,102,241,.25),
        inset 0 1px 0 rgba(255,255,255,.45);
}

.profile-header {
    height: 145px;
    background: linear-gradient(135deg, rgba(37,99,235,.92), rgba(124,58,237,.92), rgba(192,38,211,.92));
    padding: 16px 38px;
    display: flex;
    align-items: flex-end;
    gap: 22px;
    position: relative;
    overflow: visible;
}

.profile-header::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 25% 30%, rgba(255,255,255,.22), transparent 30%);
    pointer-events: none;
}

.logout-top {
    position: absolute;
    top: 18px;
    right: 24px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 2px solid #fff;
    background: transparent;
    color: #fff;
    cursor: pointer;
    font-size: 18px;
    transition: .25s;
    z-index: 5;
}

.logout-top:hover {
    background: #0f172a;
    border-color: #0f172a;
    transform: translateY(-2px) scale(1.08);
}

.avatar {
    width: 105px;
    height: 105px;
    border-radius: 22px;
    object-fit: cover;
    border: 6px solid #fff;
    transform: translateY(30px);
    box-shadow: 0 16px 35px rgba(0,0,0,.30);
    z-index: 3;
}

.profile-title {
    transform: translateY(18px);
    z-index: 3;
}

.profile-title h1 {
    margin: 0;
    color: #fff;
    font-size: 27px;
}

.profile-title p {
    margin: 5px 0 7px;
    color: #e0e7ff;
    font-weight: bold;
    font-size: 15px;
}

.status-active,
.status-inactive {
    font-weight: bold;
    font-size: 13px;
}

.status-active { color: #22ff75; }
.status-inactive { color: #ff5c5c; }

/* MENU */
.menu {
    position: absolute;
    top: 42px;
    right: 120px;
    width: 95px;
    height: 95px;
    padding: 0;
    margin: 0;
    z-index: 10;
}

.menu .toggle {
    position: absolute;
    left: 28px;
    top: 28px;
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, #2563eb, #7c3aed, #c026d3);
    border-radius: 50%;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    font-size: 22px;
    transition: transform .45s cubic-bezier(.68,-0.55,.27,1.55), background .25s ease, box-shadow .25s ease;
    will-change: transform;
    box-shadow:
        0 12px 25px rgba(0,0,0,.30),
        inset 0 1px 0 rgba(255,255,255,.35);
    z-index: 20;
}

.menu .toggle i {
    transition: transform .45s cubic-bezier(.68,-0.55,.27,1.55);
}

.menu.active .toggle,
.menu:hover .toggle {
    background: #0f172a;
    transform: rotate(225deg) scale(1.06);
    box-shadow:
        0 16px 32px rgba(0,0,0,.38),
        0 0 20px rgba(168,85,247,.45);
}

.menu.active .toggle i,
.menu:hover .toggle i {
    transform: rotate(180deg);
}

.menu li {
    list-style: none;
    position: absolute;
    left: 33px;
    top: 33px;
    opacity: 0;
    visibility: hidden;
    transform: rotate(calc(360deg / 6 * var(--i))) translateX(0) scale(.4);
    transition: transform .38s cubic-bezier(.68,-0.55,.27,1.55), opacity .25s ease, visibility .25s ease;
}

.menu.active li,
.menu:hover li {
    opacity: 1;
    visibility: visible;
    transform: rotate(calc(360deg / 6 * var(--i))) translateX(55px) scale(1);
}

.menu li button {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: none;
    background: rgba(255,255,255,.95);
    color: #1e3a8a;
    cursor: pointer;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: rotate(calc(360deg / -6 * var(--i)));
    box-shadow:
        0 8px 18px rgba(0,0,0,.20),
        inset 0 1px 0 rgba(255,255,255,.9);
    transition: transform .25s ease, background .25s ease, color .25s ease;
}

.menu li button:hover,
.menu li.active button {
    background: linear-gradient(135deg, #2563eb, #7c3aed, #c026d3);
    color: white;
    transform: rotate(calc(360deg / -6 * var(--i))) scale(1.15);
}

.menu-label {
    position: absolute;
    left: -45px;
    top: 84px;
    width: 180px;
    text-align: center;
    color: #fff;
    font-size: 12px;
    font-weight: bold;
    text-shadow: 0 2px 8px rgba(0,0,0,.35);
}

/* CONTENT */
.content {
    height: calc(86vh - 145px);
    padding: 42px 28px 28px;
    overflow-y: auto;
}

.box {
    background: transparent;
    padding: 0;
}

.section { display: none; }

.section.active {
    display: block;
    animation: fadeIn .3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(14px); }
    to { opacity: 1; transform: translateY(0); }
}

.section h3 {
    margin: 0 0 18px;
    color: #1e3a8a;
    font-size: 22px;
}

.grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}

.item {
    background: rgba(255,255,255,.72);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding: 15px;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,.45);
    box-shadow:
        0 10px 24px rgba(15,23,42,.08),
        inset 0 1px 0 rgba(255,255,255,.9);
    transition: .25s;
}

.item:hover {
    transform: translateY(-4px) scale(1.01);
    box-shadow:
        0 18px 35px rgba(15,23,42,.14),
        0 0 18px rgba(99,102,241,.15);
}

.item.full {
    grid-column: 1 / -1;
}

.item label {
    display: block;
    font-size: 12px;
    color: #64748b;
    font-weight: bold;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.item div {
    font-weight: bold;
    color: #0f172a;
}

.timeline {
    padding-left: 20px;
}

.timeline-item {
    border-left: 3px solid #93c5fd;
    padding: 0 0 20px 22px;
    position: relative;
}

.timeline-item::before {
    content: "";
    position: absolute;
    left: -9px;
    top: 3px;
    width: 14px;
    height: 14px;
    background: #2563eb;
    border-radius: 50%;
    border: 3px solid #dbeafe;
}

.timeline-card {
    background: rgba(255,255,255,.76);
    backdrop-filter: blur(14px);
    border-radius: 16px;
    padding: 16px;
    box-shadow: 0 10px 24px rgba(15,23,42,.08);
}

.timeline-title {
    font-weight: bold;
    color: #1e3a8a;
}

.timeline-date {
    font-size: 13px;
    color: #64748b;
    margin: 5px 0 8px;
}

@media (max-width: 900px) {
    body {
        padding: 15px;
        align-items: flex-start;
        overflow-y: auto;
    }

    .page-card {
        height: auto;
        min-height: 95vh;
    }

    .profile-header {
        height: auto;
        min-height: 290px;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        text-align: center;
        padding-top: 145px;
    }

    .avatar,
    .profile-title {
        transform: none;
    }

    .menu {
        top: 45px;
        right: 50%;
        transform: translateX(50%);
    }

    .content {
        height: auto;
        padding: 28px 20px;
    }

    .grid,
    .grid-3 {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<div class="bg-layer">
    <span class="wave wave-1"></span>
    <span class="wave wave-2"></span>
    <span class="wave wave-3"></span>
    <span class="orb orb-1"></span>
    <span class="orb orb-2"></span>
    <span class="orb orb-3"></span>
</div>

<div class="mouse-glow" id="mouseGlow"></div>

@php
    $isActive = (($staff->id_status_pegawai ?? $staff->id_stat_pegawai ?? null) == 1);
    $lastDigit = intval(substr($staff->mykad ?? '0', -1));
    $isFemale = ($lastDigit % 2 === 0);
    $avatar = $isFemale ? asset('assets/img/avatars/2.png') : asset('assets/img/avatars/1.png');
@endphp

<div class="page-card" id="tiltCard">

    <div class="profile-header">

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-top" title="Logout">
                <i class="mdi mdi-logout"></i>
            </button>
        </form>

        <ul class="menu" id="menu">
            <div class="toggle" onclick="toggleMenu()">
                <i class="mdi mdi-plus"></i>
            </div>

            <li style="--i:0" class="active" data-label="Peribadi">
                <button type="button" onclick="show('peribadi', this)">
                    <i class="mdi mdi-account"></i>
                </button>
            </li>

            <li style="--i:1" data-label="Perjawatan">
                <button type="button" onclick="show('perjawatan', this)">
                    <i class="mdi mdi-briefcase"></i>
                </button>
            </li>

            <li style="--i:2" data-label="Keluarga">
                <button type="button" onclick="show('keluarga', this)">
                    <i class="mdi mdi-account-group"></i>
                </button>
            </li>

            <li style="--i:3" data-label="Kelayakan">
                <button type="button" onclick="show('kelayakan', this)">
                    <i class="mdi mdi-school"></i>
                </button>
            </li>

            <li style="--i:4" data-label="Penempatan">
                <button type="button" onclick="show('penempatan', this)">
                    <i class="mdi mdi-timeline-clock-outline"></i>
                </button>
            </li>

            <li style="--i:5" data-label="Tambahan">
                <button type="button" onclick="show('tambahan', this)">
                    <i class="mdi mdi-dots-horizontal"></i>
                </button>
            </li>

            <div class="menu-label" id="menuLabel">Peribadi</div>
        </ul>

        <img src="{{ $avatar }}" class="avatar" alt="Avatar">

        <div class="profile-title">
            <h1>{{ $staff->nama_gelaran ?? '' }} {{ $staff->nama ?? '-' }}</h1>
            <p>{{ $staff->jawatan_penempatan ?? '-' }}</p>

            <div class="{{ $isActive ? 'status-active' : 'status-inactive' }}">
                <i class="mdi {{ $isActive ? 'mdi-account-check' : 'mdi-account-off' }}"></i>
                {{ $isActive ? 'Pegawai Aktif' : 'Tidak Aktif' }}
            </div>
        </div>

    </div>

    <div class="content">
        <div class="box">

            <div id="peribadi" class="section active">
                <h3>Maklumat Peribadi</h3>

                <div class="grid-3">

                    <div class="item full">
                        <label>No. MyKad</label>
                        <div>{{ $staff->mykad ?? '-' }}</div>
                    </div>

                    <div class="item">
                        <label>Jantina</label>
                        <div>{{ $staff->jantina ?? '-' }}</div>
                    </div>

                    <div class="item">
                        <label>Tarikh Lahir</label>
                        <div>{{ !empty($staff->tarikh_lahir) ? \Carbon\Carbon::parse($staff->tarikh_lahir)->format('d/m/Y') : '-' }}</div>
                    </div>

                    <div class="item">
                        <label>Tempat Lahir</label>
                        <div>{{ $staff->negeri_lahir ?? '-' }}</div>
                    </div>

                    <div class="item full">
                        <label>Status Perkahwinan</label>
                        <div>{{ $staff->status_kahwin ?? '-' }}</div>
                    </div>

                    <div class="item">
                        <label>Bangsa</label>
                        <div>{{ $staff->nama_bangsa ?? '-' }}</div>
                    </div>

                    <div class="item">
                        <label>Etnik</label>
                        <div>{{ $staff->nama_etnik ?? '-' }}</div>
                    </div>

                    <div class="item">
                        <label>Agama</label>
                        <div>{{ $staff->nama_agama ?? '-' }}</div>
                    </div>

                    <div class="item">
                        <label>No. Telefon</label>
                        <div>{{ $staff->no_telefon ?? '-' }}</div>
                    </div>

                    <div class="item">
                        <label>No. Telefon Bimbit</label>
                        <div>{{ $staff->no_hp ?? '-' }}</div>
                    </div>

                    <div class="item full">
                        <label>Emel</label>
                        <div>{{ $staff->emel ?? '-' }}</div>
                    </div>

                    <div class="item full">
                        <label>Alamat</label>
                        <div>{{ $staff->alamat ?? '-' }}</div>
                    </div>

                    <div class="item full">
                        <label>MyDigital ID</label>
                        <div>{{ $staff->status_mydid ?? '-' }}</div>
                    </div>

                </div>
            </div>

            <div id="perjawatan" class="section">
                <h3>Maklumat Perjawatan</h3>
                <div class="grid">
                    <div class="item"><label>Status Perkhidmatan</label><div>{{ $staff->status_perkhidmatan ?? '-' }}</div></div>
                    <div class="item"><label>Kumpulan Perkhidmatan</label><div>{{ $staff->kump_perkhidmatan ?? '-' }}</div></div>
                    <div class="item full"><label>Klasifikasi Perkhidmatan</label><div>{{ $staff->kod_klasifikasi_perkhidmatan ?? '-' }} @if(!empty($staff->klasifikasi_perkhidmatan)) - {{ $staff->klasifikasi_perkhidmatan }} @endif</div></div>
                    <div class="item"><label>Skim Perkhidmatan</label><div>{{ $staff->skim_perkhidmatan ?? '-' }}</div></div>
                    <div class="item"><label>Kod & Gred Skim</label><div>{{ $staff->kod_skim_perkhidmatan ?? '-' }} @if(!empty($staff->gred)) {{ $staff->gred }} @endif</div></div>
                </div>
            </div>

            <div id="keluarga" class="section">
                <h3>Maklumat Keluarga</h3>
                <div class="item full"><label>Maklumat Keluarga</label><div>Maklumat keluarga akan dipaparkan di sini.</div></div>
            </div>

            <div id="kelayakan" class="section">
                <h3>Maklumat Kelayakan</h3>
                <div class="item full"><label>Maklumat Kelayakan</label><div>Maklumat kelayakan akan dipaparkan di sini.</div></div>
            </div>

            <div id="penempatan" class="section">
                <h3>Sejarah Penempatan</h3>
                <div class="timeline">
                    @forelse (($penempatanHistory ?? []) as $pen)
                        <div class="timeline-item">
                            <div class="timeline-card">
                                <div class="timeline-title">{{ $pen->kategori_penempatan ?? 'Penempatan' }}</div>
                                <div class="timeline-date">
                                    @if ((int)($pen->id_lkp_penempatan ?? 0) === 4)
                                        {{ !empty($pen->tarikh_keluar) ? \Carbon\Carbon::parse($pen->tarikh_keluar)->format('d/m/Y') : '-' }}
                                    @else
                                        {{ !empty($pen->tarikh_masuk) ? \Carbon\Carbon::parse($pen->tarikh_masuk)->format('d/m/Y') : '-' }}
                                    @endif
                                </div>
                                @if (($pen->id_lkp_penempatan ?? null) == 4)
                                    <div>{{ $pen->in_out ?? '-' }}</div>
                                @else
                                    <div>{{ $pen->nama_agensi ?? '-' }}</div>
                                    <div><strong>{{ $pen->nama_bahagian ?? '-' }}</strong></div>
                                    <div>{{ $pen->nama_seksyen ?? '-' }}</div>
                                    <div>{{ $pen->nama_cawangan ?? '-' }}</div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="item full"><label>Penempatan</label><div>Tiada rekod penempatan direkodkan.</div></div>
                    @endforelse
                </div>
            </div>

            <div id="tambahan" class="section">
                <h3>Maklumat Tambahan</h3>
                <div class="item full"><label>Maklumat Tambahan</label><div>Maklumat tambahan akan dipaparkan di sini.</div></div>
            </div>

        </div>
    </div>

</div>

<script>
function toggleMenu() {
    document.getElementById('menu').classList.toggle('active');
}

function show(id, button) {
    document.querySelectorAll('.section').forEach(e => e.classList.remove('active'));
    document.getElementById(id).classList.add('active');

    document.querySelectorAll('.menu li').forEach(li => li.classList.remove('active'));
    button.closest('li').classList.add('active');

    document.getElementById('menuLabel').textContent = button.closest('li').dataset.label;
}

const glow = document.getElementById('mouseGlow');
document.addEventListener('mousemove', function(e) {
    glow.style.left = e.clientX + 'px';
    glow.style.top = e.clientY + 'px';
});

const card = document.getElementById('tiltCard');
card.addEventListener('mousemove', function(e) {
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    const rotateY = ((x / rect.width) - 0.5) * 6;
    const rotateX = ((y / rect.height) - 0.5) * -6;

    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
});

card.addEventListener('mouseleave', function() {
    card.style.transform = 'rotateX(0deg) rotateY(0deg)';
});
</script>

</body>
</html>
