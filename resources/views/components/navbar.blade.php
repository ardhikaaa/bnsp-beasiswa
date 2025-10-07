<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .navbar {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }
        
        .menu-item {
            position: relative;
            overflow: hidden;
        }
        
        .menu-item::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            transform: translateX(-50%);
            transition: width 0.3s ease;
            border-radius: 2px 2px 0 0;
        }
        
        .menu-item.active::after,
        .menu-item:hover::after {
            width: 80%;
        }
        
        .logo-container {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border-radius: 12px;
            padding: 0.5rem 1rem;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.1);
        }
        
        .icon-wrapper {
            transition: all 0.3s ease;
        }
        
        .menu-item:hover .icon-wrapper {
            transform: scale(1.1) rotate(5deg);
        }
        
        .menu-item.active .icon-wrapper {
            animation: bounce 1s ease-in-out infinite;
        }
        
        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-3px);
            }
        }
        
        .mobile-menu {
            transform: translateY(-100%);
            transition: transform 0.3s ease-in-out;
        }
        
        .mobile-menu.active {
            transform: translateY(0);
        }
        
        .cta-button {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="navbar fixed top-0 left-0 right-0 z-50 border-b border-blue-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Logo -->
            <a href="/" class="flex-shrink-0">
                <div class="logo-container">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="hidden sm:block">
                            <h1 class="text-lg font-bold text-gray-800">Beasiswa</h1>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-1">
                    <a href="/" class="menu-item {{ request()->is('/') ? 'active' : '' }} flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold {{ request()->is('/') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-700' }} transition-all duration-300">
                    <div class="icon-wrapper">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="m10.262 16c-.165.64-.262 1.308-.262 2 0 .339.028.672.069 1h-8.569c-.828 0-1.5-.672-1.5-1.5s.672-1.5 1.5-1.5zm.325 5h-9.087c-.828 0-1.5.672-1.5 1.5s.672 1.5 1.5 1.5h11.221c-.926-.815-1.663-1.838-2.134-3zm13.413-3c0 3.314-2.686 6-6 6s-6-2.686-6-6 2.686-6 6-6 6 2.686 6 6zm-4.447-.505-2.792-.559c-.304-.061-.514-.36-.449-.678.055-.272.309-.458.587-.458h2.307c.203 0 .387.087.515.226.154.167.437.274.664.274.655 0 1.01-.763.592-1.266-.422-.509-1.059-.833-1.77-.833h-.405v-.4c0-.442-.358-.8-.8-.8s-.8.358-.8.8v.4h-.28c-1.091 0-2.046.786-2.199 1.866-.163 1.158.613 2.216 1.725 2.439l2.791.559c.304.062.514.359.451.677-.054.273-.308.46-.586.46h-2.334c-.203 0-.387-.087-.515-.226-.154-.167-.437-.274-.664-.274-.655 0-1.01.763-.592 1.266.422.509 1.059.833 1.77.833h.431v.4c0 .442.358.8.8.8s.8-.358.8-.8v-.4h.28c1.091 0 2.046-.785 2.199-1.865.164-1.158-.613-2.217-1.725-2.439zm4.447-11.995v4c0 .829-.672 1.5-1.5 1.5s-1.5-.671-1.5-1.5v-1.743l-2 .84v.903c0 .829-.672 1.5-1.5 1.5-.711 0-1.303-.496-1.458-1.16l-1.553.652c-.8.336-1.658.504-2.516.504-.863 0-1.726-.17-2.529-.509l-1.444-.611v2.623c0 .829-.671 1.5-1.5 1.5s-1.5-.671-1.5-1.5v-3.892l-4.084-1.726c-.555-.234-.916-.779-.916-1.381s.361-1.147.916-1.381l8.528-3.606c1.602-.678 3.441-.68 5.045-.006l8.59 3.609c.547.234.916.787.92 1.383zm-5.372 0-5.301-2.227c-.863-.362-1.853-.362-2.715.003l-5.26 2.224 5.26 2.224c.863.366 1.853.366 2.715.003z"/>
                        </svg>
                    </div>
                    <span>Beasiswa</span>
                </a>

                <a href="/daftar" class="menu-item {{ request()->is('daftar') ? 'active' : '' }} flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold {{ request()->is('daftar') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-700' }} transition-all duration-300">
                    <div class="icon-wrapper">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21,15H3c-1.65,0-3-1.35-3-3s1.35-3,3-3H21c1.65,0,3,1.35,3,3s-1.35,3-3,3ZM15,6H3c-1.65,0-3-1.35-3-3S1.35,0,3,0H15c1.65,0,3,1.35,3,3s-1.35,3-3,3Zm-6,18H3c-1.65,0-3-1.35-3-3s1.35-3,3-3h6c1.65,0,3,1.35,3,3s-1.35,3-3,3Z"/>
                        </svg>
                    </div>
                    <span>Hasil</span>
                </a>
            </div>

            <!-- CTA Button & Mobile Toggle -->
            <div class="flex items-center gap-3">
                <button id="open-daftar-modal" class="hidden md:flex cta-button items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <span>Daftar Sekarang</span>
                </button>

                <button id="mobile-menu-toggle" class="md:hidden p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path id="close-icon" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="mobile-menu md:hidden absolute top-full left-0 right-0 bg-white border-b border-blue-100 shadow-lg">
        <div class="px-4 py-4 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M0,12V6C0,3.243,2.243,1,5,1h14c2.757,0,5,2.243,5,5v6h-3v-1c0-2.206-1.794-4-4-4h-2c-1.2,0-2.266,.542-3,1.382-.734-.84-1.8-1.382-3-1.382h-2c-2.206,0-4,1.794-4,4v1H0Z"/>
                </svg>
                <span>Beasiswa</span>
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12,24A12,12,0,1,0,0,12,12.013,12.013,0,0,0,12,24ZM12,5a1.5,1.5,0,1,1-1.5,1.5A1.5,1.5,0,0,1,12,5Zm-1,5h1a2,2,0,0,1,2,2v6a1,1,0,0,1-2,0V12H11a1,1,0,0,1,0-2Z"/>
                </svg>
                <span>Hasil</span>
            </a>

            <button class="cta-button w-full flex items-center justify-center gap-2 px-5 py-3 rounded-lg text-sm font-semibold text-white mt-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                <span>Hubungi Kami</span>
            </button>
        </div>
    </div>
</nav>

<!-- Modal Pendaftaran -->
<div id="daftar-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-6 w-full max-w-xl shadow-lg rounded-md bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Form Pendaftaran Beasiswa</h3>
            <button id="close-daftar-modal" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        @if ($errors->any())
            <div class="md:col-span-2 mb-3 bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="form-daftar" action="{{ route('daftar.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" required inputmode="numeric" pattern="^\+?\d+$" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" oninput="this.value=this.value.replace(/[^0-9+]/g,'').replace(/(?!^)\+/g,'')">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                <select name="semester" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled selected>Pilih semester</option>
                    @for($i=1;$i<=8;$i++)
                        <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">IPK</label>
                <div class="flex gap-2">
                    <input id="ipk-input" type="number" name="ipk" step="0.01" min="0" max="4" placeholder="(acak)" value="{{ old('ipk') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
                    <button type="button" id="randomize-ipk" class="px-3 py-2 bg-indigo-100 text-indigo-700 rounded-md hover:bg-indigo-200">Acak</button>
                </div>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilihan Beasiswa</label>
                <select name="beasiswa_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled selected>Pilih beasiswa</option>
                    @if(isset($beasiswas) && $beasiswas->count())
                        @foreach($beasiswas as $b)
                            <option value="{{ $b->id }}" {{ old('beasiswa_id') == $b->id ? 'selected' : '' }}>{{ $b->nama_beasiswa }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">File (PDF/JPG/PNG, max 2MB)</label>
                <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required class="w-full">
            </div>

            <div class="md:col-span-2 flex justify-end gap-2 mt-2">
                <button type="button" id="cancel-daftar" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Kirim</button>
            </div>
        </form>
    </div>
    
</div>

<script>
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');
    const openDaftarBtn = document.getElementById('open-daftar-modal');
    const daftarModal = document.getElementById('daftar-modal');
    const closeDaftarBtn = document.getElementById('close-daftar-modal');
    const cancelDaftarBtn = document.getElementById('cancel-daftar');
    const formDaftar = document.getElementById('form-daftar');
    const ipkInputEl = document.getElementById('ipk-input');
    const beasiswaSelect = formDaftar ? formDaftar.querySelector('select[name="beasiswa_id"]') : null;
    const fileInputEl = formDaftar ? formDaftar.querySelector('input[name="file"]') : null;

    mobileMenuToggle.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
        menuIcon.classList.toggle('hidden');
        closeIcon.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!mobileMenuToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
            mobileMenu.classList.remove('active');
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            mobileMenu.classList.remove('active');
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    });

    function setDisabled(el, disabled) {
        if (!el) return;
        el.disabled = disabled;
        el.classList.toggle('opacity-50', disabled);
        el.classList.toggle('cursor-not-allowed', disabled);
    }

    function updateEligibility() {
        const val = parseFloat(ipkInputEl ? ipkInputEl.value : '0');
        const shouldDisable = isNaN(val) || val < 3;
        setDisabled(beasiswaSelect, shouldDisable);
        setDisabled(fileInputEl, shouldDisable);
    }

    function randomIpk() {
        const ipkInput = document.getElementById('ipk-input');
        if (!ipkInput) return;
        const val = Math.max(1, Math.min(4, (Math.random() * 3 + 1))).toFixed(2);
        ipkInput.value = val;
        updateEligibility();
    }

    function openDaftarModal() {
        if (daftarModal) daftarModal.classList.remove('hidden');
        // set random IPK each time modal opens and update eligibility
        randomIpk();
    }
    function closeDaftarModal() {
        if (daftarModal) daftarModal.classList.add('hidden');
    }

    if (openDaftarBtn) openDaftarBtn.addEventListener('click', openDaftarModal);
    if (closeDaftarBtn) closeDaftarBtn.addEventListener('click', closeDaftarModal);
    if (cancelDaftarBtn) cancelDaftarBtn.addEventListener('click', closeDaftarModal);

    // Close when clicking outside modal content
    if (daftarModal) {
        daftarModal.addEventListener('click', (e) => {
            if (e.target === daftarModal) closeDaftarModal();
        });
    }

    // Close with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeDaftarModal();
    });

    // If IPK empty, set a random 2-decimal between 2.00 and 4.00 before submit
    // Randomize IPK on button click
    const randomizeBtn = document.getElementById('randomize-ipk');
    if (randomizeBtn) randomizeBtn.addEventListener('click', randomIpk);

    // Re-evaluate eligibility on manual changes (if readonly removed later)
    if (ipkInputEl) ipkInputEl.addEventListener('input', updateEligibility);

    // Prevent submit when requirements not met (IPK < 3)
    if (formDaftar) {
        formDaftar.addEventListener('submit', (e) => {
            updateEligibility();
            if (beasiswaSelect && beasiswaSelect.disabled || fileInputEl && fileInputEl.disabled) {
                e.preventDefault();
                alert('IPK kurang dari 3. Pilihan Beasiswa dan File tidak tersedia. Silakan acak IPK hingga ≥ 3 untuk melanjutkan.');
            }
        });
    }
</script>

</body>
</html>
