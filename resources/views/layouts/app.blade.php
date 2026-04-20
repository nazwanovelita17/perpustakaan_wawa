<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --peach: #ffb7a5;
    --blue: #a8d8ff;
    --green: #b8f2e6;
    --gray: #f1f3f5;

    --gradient-main: linear-gradient(135deg, #ffb7a5, #a8d8ff, #b8f2e6);
    --gradient-soft: linear-gradient(135deg, #ffe5dd, #eaf6ff);

    --shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* BODY */
body {
    background: var(--gradient-soft);
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    background: var(--gradient-main);
    color: white;
    position: fixed;
    box-shadow: var(--shadow);
}

.sidebar h4 {
    background: rgba(255,255,255,0.2);
    padding: 20px;
    border-radius: 0 0 20px 20px;
    text-align: center;
}

.sidebar a {
    display: flex;
    align-items: center;
    padding: 14px 20px;
    color: white;
    text-decoration: none;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.3);
}

/* MAIN */
.main {
    margin-left: 260px;
    padding: 25px;
}

/* TOPBAR */
.topbar {
    background: rgba(255,255,255,0.7);
    padding: 15px 25px;
    border-radius: 20px;
    box-shadow: var(--shadow);

    /* 🔥 FIX DROPDOWN */
    overflow: visible !important;
    position: relative;
    z-index: 10;
}

/* CARD */
.card {
    border-radius: 20px;
    box-shadow: var(--shadow);
    border: none;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-6px) scale(1.02);
}

/* BUTTON */
.btn-custom {
    background: linear-gradient(135deg, #ffb7a5, #a8d8ff);
    border: none;
    border-radius: 50px;
}

/* DROPDOWN FIX */
.dropdown-menu {
    border-radius: 15px;
    z-index: 9999;
    position: absolute;
    animation: fadeDropdown 0.3s ease;
}

@keyframes fadeDropdown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ANIMASI CARD */
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate {
    opacity: 0;
    animation: fadeUp 0.6s ease forwards;
}

.delay-1 { animation-delay: 0.1s; }
.delay-2 { animation-delay: 0.2s; }
.delay-3 { animation-delay: 0.3s; }
.delay-4 { animation-delay: 0.4s; }

/* RESPONSIVE */
@media (max-width: 768px) {
    .sidebar { display: none; }
    .main { margin-left: 0; }
}
/* RIPPLE EFFECT */
.card {
    position: relative;
    overflow: hidden;
}

@keyframes ripple {
    to {
        transform: scale(2);
        opacity: 0;
    }
}
table, td, th {
    pointer-events: auto !important;
}

.btn {
    position: relative;
    z-index: 5;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar p-3">
    <h4>📚 Perpustakaan</h4>

@if(session()->has('user') && session('user.role') === 'user')
    <a href="/dashboard"><i class="bi bi-house me-2"></i>Dashboard</a>
    <a href="/buku"><i class="bi bi-book me-2"></i>Buku</a>
    <a href="/peminjaman"><i class="bi bi-plus-circle me-2"></i>Peminjaman</a>
    <a href="/pengembalian"><i class="bi bi-arrow-return-left me-2"></i>Pengembalian</a>
    <a href="/loans"><i class="bi bi-list-ul me-2"></i>Daftar Peminjaman</a>
@else
    <a href="/dashboard"><i class="bi bi-house me-2"></i>Dashboard</a>
    <a href="/buku"><i class="bi bi-book me-2"></i>Buku</a>
    <a href="/admin/approvals"><i class="bi bi-check-circle me-2"></i>Approval</a>
    <a href="/loans"><i class="bi bi-list-ul me-2"></i>Daftar Peminjaman</a>
@endif
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Sirkulasi Buku</h5>

        <!-- DROPDOWN PROFILE -->
        <div class="dropdown">

            <button class="btn d-flex align-items-center gap-2 dropdown-toggle"
                    data-bs-toggle="dropdown"
                    style="background:#ffffffcc; border-radius:50px;">

                <i class="bi bi-person-circle"></i>
                {{ session('user')['name'] ?? 'User' }}
            </button>

            <ul class="dropdown-menu dropdown-menu-end mt-2 shadow">

                <li class="px-3 py-2 text-muted small">
                    {{ session('user')['email'] ?? '-' }}
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </div>

    <!-- CONTENT -->
{{-- Fixed toast removed, handled per-page --}}
    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* COUNTER ANIMASI */
const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {
    const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        let count = +counter.innerText;

        const speed = 20;
        const increment = target / speed;

        if (count < target) {
            counter.innerText = Math.ceil(count + increment);
            setTimeout(updateCount, 30);
        } else {
            counter.innerText = target;
        }
    };

    updateCount();
});

/* RIPPLE EFFECT */
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', function(e) {
        let ripple = document.createElement("span");

        ripple.style.position = "absolute";
        ripple.style.background = "rgba(255,255,255,0.6)";
        ripple.style.borderRadius = "50%";
        ripple.style.transform = "scale(0)";
        ripple.style.animation = "ripple 0.6s linear";

        let rect = this.getBoundingClientRect();
        ripple.style.width = ripple.style.height = rect.width + "px";
        ripple.style.left = e.clientX - rect.left - rect.width / 2 + "px";
        ripple.style.top = e.clientY - rect.top - rect.width / 2 + "px";

        this.appendChild(ripple);

        setTimeout(() => ripple.remove(), 600);
    });
});
</script>
</body>
</html>