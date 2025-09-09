<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Manajemen Karyawan — Dayans</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* --- Easing & durations (konstanta UX) --- */
    :root{
      --dur-fast: 180ms;
      --dur-normal: 360ms;
      --easing: cubic-bezier(.2,.9,.3,1);
      --accent-1: #0f62fe;
      --accent-2: #0066ff;
      --muted: #6b7280;
    }

    /* --- Halaman masuk/keluar (slide+fade) --- */
    @keyframes pageIn {
      from { opacity: 0; transform: translateY(10px) scale(.995); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes pageOut {
      from { opacity: 1; transform: translateY(0) scale(1); }
      to   { opacity: 0; transform: translateY(-8px) scale(.995); }
    }
    .page-enter { animation: pageIn var(--dur-normal) var(--easing) both; }
    .page-exit  { animation: pageOut var(--dur-fast) var(--easing) both; }

    /* --- Overlay success full-screen --- */
    .overlay {
      backdrop-filter: blur(6px) saturate(120%);
      background: rgba(2,6,23,0.45);
      display: grid;
      place-items: center;
      transition: opacity var(--dur-fast) var(--easing);
    }
    .overlay-hidden { opacity: 0; pointer-events: none; }
    .overlay-visible { opacity: 1; pointer-events: all; }

    /* --- Checkmark container animation --- */
    @keyframes popScale {
      0% { transform: scale(.6); opacity: 0; }
      60% { transform: scale(1.12); opacity: 1; }
      100% { transform: scale(1); }
    }
    .check-wrap { animation: popScale 520ms var(--easing) both; }

    /* --- SVG path drawing (ceklist) --- */
    .check-path {
      stroke-dasharray: 80;
      stroke-dashoffset: 80;
      animation: drawPath 520ms var(--easing) 160ms forwards;
    }
    @keyframes drawPath { to { stroke-dashoffset: 0; } }

    /* --- Row entry animation --- */
    @keyframes rowIn {
      from { opacity: 0; transform: translateY(6px) scale(.995); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .row-enter {
      animation: rowIn 360ms var(--easing) both;
    }

    /* --- Small touches --- */
    .btn-ghost:hover { transform: translateY(-4px); transition: transform var(--dur-normal) var(--easing); }
    .card { transition: transform var(--dur-normal) var(--easing), box-shadow var(--dur-normal) var(--easing); }
    .card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(2,6,23,0.08); }

    /* rounded / modern */
    .rounded-xl-2 { border-radius: 18px; }

    /* responsive tweaks */
    @media (max-width: 880px) {
      aside { display: none; }
      .mobile-only { display: block; }
    }

    .nav-item.active {
  background-color: rgba(255, 255, 255, 0.15);
  border-left: 4px solid #38bdf8; /* biru terang */
  padding-left: 0.75rem; /* supaya teks geser dikit */
}

  </style>
</head>
<body class="bg-slate-50 antialiased text-slate-800">

  <!-- ===== LOGIN PAGE ===== -->
  <main id="loginPage" class="min-h-screen flex flex-col">
    <header class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-sky-700   to-indigo-700
     text-white shadow">
      <div class="flex items-center gap-3">
        <div class="bg-white/10 p-2 rounded-lg shadow-sm">
        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M30 28V12C30 10.8954 29.1046 10 28 10H27.8994C27.369 10 26.8604 10.2109 26.4854 10.5859L10.5859 26.4854C10.2109 26.8604 10 27.369 10 27.8994V40H0V27.8994C2.15312e-05 24.7168 1.26423 21.6645 3.51465 19.4141L19.4141 3.51465C21.6645 1.26423 24.7168 2.1373e-05 27.8994 0H28C34.6274 0 40 5.37258 40 12V28C40 34.6274 34.6274 40 28 40H14V30H28C29.1046 30 30 29.1046 30 28Z M0 0H17L7 10H0V0Z" fill="#ffffff"></path>
</svg>
        </div>
        <h1 class="text-lg font-semibold tracking-tight">PT Dayans — Manajemen Data Karyawan</h1>
      </div>
    </header>

    <section class="flex-1 flex items-center justify-center px-6">
      <div class="max-w-xl w-full">
        <div class="bg-white rounded-xl-2 card p-8 shadow-lg border">
          <h2 class="text-2xl font-semibold mb-2">Selamat datang, Di Halaman Admin</h2>
          <p class="text-sm text-slate-500 mb-6">Masukkan Keterangan Data untuk masuk ke dashboard manajemen karyawan.</p>

          <form id="loginForm" class="space-y-4" onsubmit="event.preventDefault(); goTo('dashboardPage')">
            <div>
              <label class="block text-sm font-medium mb-1">Username</label>
              <input id="loginUser" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-400 transition" placeholder="admin" />
            </div>

            <div>
              <label class="block text-sm font-medium mb-1">Password</label>
              <input id="loginPass" type="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-400 transition" placeholder="••••••" />
            </div>

            <div class="flex gap-3 items-center">
              <button type="submit" class="flex-1 bg-gradient-to-r from-sky-600 to-indigo-700 text-white py-2 rounded-lg shadow hover:opacity-95 transition transform active:scale-95">Masuk</button>
              <button type="button" class="px-4 py-2 rounded-lg border border-slate-200 text-sm btn-ghost" onclick="demoFill()">Isi Demo</button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <!-- ===== DASHBOARD (default hidden) ===== -->
  <div id="dashboardPage" class="hidden min-h-screen flex">
   <!-- SIDEBAR -->
<aside class="w-72 bg-gradient-to-b from-indigo-700 to-indigo-600 text-white p-6 min-h-screen shadow-lg flex flex-col">
  <!-- Logo -->
<div class="mb-10 flex items-center gap-3">
  <!-- SVG Logo -->
  <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M30 28V12C30 10.8954 29.1046 10 28 10H27.8994C27.369 10 26.8604 10.2109 26.4854 10.5859L10.5859 26.4854C10.2109 26.8604 10 27.369 10 27.8994V40H0V27.8994C2.15312e-05 24.7168 1.26423 21.6645 3.51465 19.4141L19.4141 3.51465C21.6645 1.26423 24.7168 2.1373e-05 27.8994 0H28C34.6274 0 40 5.37258 40 12V28C40 34.6274 34.6274 40 28 40H14V30H28C29.1046 30 30 29.1046 30 28Z M0 0H17L7 10H0V0Z" fill="#ffffff"></path>
</svg>
  <div>
    <div class="text-2xl font-bold">Dayans</div>
    <div class="text-sm text-indigo-100/70">Manajemen Karyawan</div>
  </div>
</div>


  <!-- Navigation -->
  <nav id="sidebarMenu" class="flex flex-col gap-1 flex-1">
    <button data-page="dashboardPage"
      class="nav-item px-4 py-2 rounded-lg flex items-center gap-3 hover:bg-indigo-500/20 transition">
      📊 <span>Dashboard</span>
    </button>
    <button data-page="dashboardPage"
      class="nav-item px-4 py-2 rounded-lg flex items-center gap-3 hover:bg-indigo-500/20 transition">
      👥 <span>Data Karyawan</span>
    </button>
  </nav>

  <!-- Logout -->
  <div class="mt-6">
    <button onclick="goToPage('loginPage')"
      class="w-full flex items-center gap-3 px-4 py-2 rounded-lg bg-red-500/90 hover:bg-red-600 transition">
      🚪 <th class="p-3">Logout</th>
    </button>
  </div>
</aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 p-10">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h2 class="text-2xl font-bold">Manajemen Karyawan</h2>
          <p class="text-sm text-slate-500">Kelola data karyawan, tambah, edit, dan cetak laporan.</p>
        </div>
        <div class="flex items-center gap-3">
          <button onclick="goTo('formPage','add')" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-500 to-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:scale-[1.02] transition">+ Tambah</button>
          <input id="searchInput" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-sky-400 transition" placeholder="Cari nama / NIK..." />
        </div>
      </div>

      <div class="bg-white rounded-xl-2 shadow p-4 card overflow-hidden">
        <table class="w-full text-sm table-auto">
          <thead class="bg-slate-50 sticky top-0">
            <tr class="text-left">
              <th class="p-3">ID</th>
              <th class="p-3">Nama</th>
              <th class="p-3">Jabatan</th>
              <th class="p-3">NIK</th>
              <th class="p-3">Aksi</th>
            </tr>
          </thead>
          <tbody id="employeeTable">

          
            <!-- sample row -->
            <tr class="border-b hover:bg-slate-50 transition">
              <td class="p-3">01</td>
              <td class="p-3">Aldrich Ryu</td>
              <td class="p-3">Admin</td>
              <td class="p-3">08986521</td>
              <td class="p-3">
                <div class="flex gap-2">
                  <button class="px-3 py-1 rounded-md bg-indigo-600 text-white" onclick="editRow(this.closest('tr'))">Edit</button>
                  <button class="px-3 py-1 rounded-md bg-red-500 text-white" onclick="deleteRow(this.closest('tr'))">Hapus</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <!-- ===== FORM PAGE (Tambah/Edit) ===== -->
  <div id="formPage" class="hidden min-h-screen flex flex-col">
    <header class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-sky-700 to-indigo-700 text-white shadow">
      <div class="flex items-center gap-3">
        <div class="bg-white/10 p-2 rounded-lg">
        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M30 28V12C30 10.8954 29.1046 10 28 10H27.8994C27.369 10 26.8604 10.2109 26.4854 10.5859L10.5859 26.4854C10.2109 26.8604 10 27.369 10 27.8994V40H0V27.8994C2.15312e-05 24.7168 1.26423 21.6645 3.51465 19.4141L19.4141 3.51465C21.6645 1.26423 24.7168 2.1373e-05 27.8994 0H28C34.6274 0 40 5.37258 40 12V28C40 34.6274 34.6274 40 28 40H14V30H28C29.1046 30 30 29.1046 30 28Z M0 0H17L7 10H0V0Z" fill="#ffffff"></path>
</svg>
        </div>
        <h2 id="formHeading" class="text-lg font-semibold">Tambah Karyawan</h2>
      </div>
      <div class="text-sm opacity-90">
        <button class="bg-white/10 px-3 py-2 rounded-lg hover:bg-white/20" onclick="goTo('dashboardPage')">Kembali</button>
      </div>
    </header>

    <section class="flex-1 flex items-center justify-center p-8 bg-gradient-to-br from-slate-50 to-slate-100">
      <div class="w-full max-w-lg">
        <form id="mainForm" class="bg-white rounded-xl-2 p-8 shadow card" onsubmit="event.preventDefault(); saveData();">
          <div class="grid grid-cols-1 gap-4">
            <div>
              <label class="text-sm font-medium mb-1 block">Nama</label>
              <input id="fNama" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 transition" />
            </div>

            <div>
              <label class="text-sm font-medium mb-1 block">Jabatan</label>
              <input id="fJabatan" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 transition" />
            </div>

            <div>
              <label class="text-sm font-medium mb-1 block">NIK</label>
              <input id="fNIK" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 transition" />
            </div>

            <div class="flex gap-3">
              <button class="flex-1 bg-gradient-to-r from-sky-500 to-indigo-600 text-white py-2 rounded-lg shadow" type="submit">Simpan</button>
              <button type="button" class="flex-1 border rounded-lg py-2" onclick="goTo('dashboardPage')">Batal</button>
            </div>
          </div>
        </form>
      </div>
    </section>
  </div>

  <!-- ===== SUCCESS OVERLAY (besar, animasi menggambar ceklis) ===== -->
  <div id="successOverlay" class="overlay overlay-hidden fixed inset-0 z-50">
    <div class="bg-white rounded-full w-44 h-44 flex items-center justify-center shadow-2xl check-wrap">
      <!-- SVG ceklis: stroke animated -->
      <svg viewBox="0 0 64 64" class="w-28 h-28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle cx="32" cy="32" r="30" stroke="#e6f6ec" stroke-width="4" />
        <path class="check-path" d="M16 34 L28 46 L48 18" stroke="#16a34a" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>
  </div>

  
  <script>

    // Sidebar menu active state
document.querySelectorAll('#sidebarMenu .nav-item').forEach(btn => {
  btn.addEventListener('click', () => {
    // remove active dari semua
    document.querySelectorAll('#sidebarMenu .nav-item').forEach(b => b.classList.remove('active'));
    // add active ke yg diklik
    btn.classList.add('active');
    // pindah halaman (sementara dashboard & data karyawan sama2 dashboardPage)
    goToPage(btn.dataset.page);
  });
});

// default aktif = Dashboard
document.querySelector('#sidebarMenu .nav-item').classList.add('active');


    /* ---------- Page navigation with smooth enter/exit ---------- */
    function currentVisiblePage(){
      const pages = ['loginPage','dashboardPage','formPage'];
      return pages.find(id => !document.getElementById(id).classList.contains('hidden'));
    }

    function goTo(targetId, mode){
      const currentId = currentVisiblePage();
      if(currentId === targetId) return;

      const currentEl = document.getElementById(currentId);
      const nextEl = document.getElementById(targetId);

      // play exit animation
      currentEl.classList.add('page-exit');
      currentEl.addEventListener('animationend', function onEnd(){
        currentEl.classList.remove('page-exit');
        currentEl.classList.add('hidden');
        currentEl.removeEventListener('animationend', onEnd);

        // show next with enter animation
        nextEl.classList.remove('hidden');
        nextEl.classList.add('page-enter');
        nextEl.addEventListener('animationend', function onIn(){
          nextEl.classList.remove('page-enter');
          nextEl.removeEventListener('animationend', onIn);
        });
      });

      // if navigated to form with mode 'add' or 'edit' set heading and fill
      if(targetId === 'formPage') {
        const heading = document.getElementById('formHeading');
        if(mode === 'edit') heading.textContent = 'Edit Karyawan';
        else heading.textContent = 'Tambah Karyawan';
      }
    }

    /* convenience wrapper for login 'submit' */
    function goToDashboard(){
      goTo('dashboardPage');
    }

    /* called from login form */
    function goTo(target){
      // generic goTo wrapper using names above
      // overload: if first argument is event (older call), just go to dashboard
      if(arguments.length === 0) return;
      if(target === 'dashboardPage') {
        // simple validation demo (can be expanded)
        const u = document.getElementById('loginUser').value.trim();
        const p = document.getElementById('loginPass').value.trim();
        if(!u || !p){ alert('Silakan isi username & password demo'); return; }
      }
      // perform page transition
      goToPage(target);
    }

    // Separate small wrapper to avoid name conflict
    function goToPage(targetId, mode){
      const currentId = currentVisiblePage();
      if(currentId === targetId) return;

      // find elements
      const currentEl = document.getElementById(currentId);
      const nextEl = document.getElementById(targetId);

      // if no current (first load), just show
      if(!currentEl){
        nextEl.classList.remove('hidden');
        nextEl.classList.add('page-enter');
        nextEl.addEventListener('animationend', () => nextEl.classList.remove('page-enter'), {once:true});
        return;
      }

      // start exit
      currentEl.classList.add('page-exit');
      currentEl.addEventListener('animationend', function onOut(){
        currentEl.classList.remove('page-exit');
        currentEl.classList.add('hidden');
        currentEl.removeEventListener('animationend', onOut);

        // show next
        nextEl.classList.remove('hidden');
        nextEl.classList.add('page-enter');
        nextEl.addEventListener('animationend', function onIn(){
          nextEl.classList.remove('page-enter');
          nextEl.removeEventListener('animationend', onIn);
        }, {once:true});
      }, {once:true});

      // if navigated to form with mode
      if(targetId === 'formPage') {
        const heading = document.getElementById('formHeading');
        if(mode === 'edit') heading.textContent = 'Edit Karyawan';
        else heading.textContent = 'Tambah Karyawan';
      }
    }

    /* Demo helper: isi demo login */
    function demoFill(){
      document.getElementById('loginUser').value = 'admin';
      document.getElementById('loginPass').value = 'password';
    }

    /* ---------- Table helpers (add/edit/delete rows with animation) ---------- */
    function saveData(){
      // read form
      const name = document.getElementById('fNama').value.trim();
      const job  = document.getElementById('fJabatan').value.trim();
      const nik  = document.getElementById('fNIK').value.trim();
      if(!name || !job || !nik){ alert('Isi semua field terlebih dahulu'); return; }

      // generate ID (simple increment)
      const table = document.getElementById('employeeTable');
      const newId = String(table.children.length + 1).padStart(2,'0');

      // create new row
      const tr = document.createElement('tr');
      tr.className = 'border-b hover:bg-slate-50 transition row-enter';
      tr.innerHTML = `
        <td class="p-3">${newId}</td>
        <td class="p-3">${escapeHtml(name)}</td>
        <td class="p-3">${escapeHtml(job)}</td>
        <td class="p-3">${escapeHtml(nik)}</td>
        <td class="p-3">
          <div class="flex gap-2">
            <button class="px-3 py-1 rounded-md bg-indigo-600 text-white" onclick="editRow(this.closest('tr'))">Edit</button>
            <button class="px-3 py-1 rounded-md bg-red-500 text-white" onclick="deleteRow(this.closest('tr'))">Hapus</button>
          </div>
        </td>
      `;

      table.appendChild(tr);

      // clear form
      document.getElementById('fNama').value = '';
      document.getElementById('fJabatan').value = '';
      document.getElementById('fNIK').value = '';

      // show overlay success big
      showSuccessOverlay();
    }

    function editRow(tr){
      // populate form with row data and go to form
      const cols = tr.querySelectorAll('td');
      document.getElementById('fNama').value = cols[1].textContent.trim();
      document.getElementById('fJabatan').value = cols[2].textContent.trim();
      document.getElementById('fNIK').value = cols[3].textContent.trim();
      goToPage('formPage','edit');

      // After saving, this demo doesn't replace the same row (could be implemented)
    }

    function deleteRow(tr){
      tr.remove();
    }

    /* ---------- Success overlay controls ---------- */
    function showSuccessOverlay(){
      const overlay = document.getElementById('successOverlay');
      overlay.classList.remove('overlay-hidden');
      overlay.classList.add('overlay-visible');

      // restart svg animation (reflow trick)
      const path = overlay.querySelector('.check-path');
      path.style.animation = 'none';
      // force reflow
      void path.offsetWidth;
      path.style.animation = '';

      // auto hide after 1.3s, then go back to dashboard if currently on form
      setTimeout(() => {
        overlay.classList.remove('overlay-visible');
        overlay.classList.add('overlay-hidden');
        // return to dashboard page
        goToPage('dashboardPage');
      }, 1250);
    }

    /* small util to prevent XSS on inserted text */
    function escapeHtml(text){
      return text.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;');
    }

    /* ---------- keyboard & accessibility (esc to close overlay) ---------- */
    document.addEventListener('keydown', (e) => {
      if(e.key === 'Escape'){
        document.getElementById('successOverlay').classList.add('overlay-hidden');
      }
    });

    /* On initial load: show login (already visible) */
  </script>
</body>
</html>
