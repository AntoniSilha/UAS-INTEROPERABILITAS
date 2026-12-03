<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SIPOLI - Panel Data Mahasiswa</title>

        <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    </head>
    <body data-api-base="{{ url('/api') }}">
        <div id="toast" class="toast" role="status" aria-live="polite"></div>

        <section id="loginView" class="auth-shell">
            <div class="auth-card">
                <div class="brand">
                    <span class="brand-mark" data-icon="cap"></span>
                    <span class="brand-copy">
                        <strong>SIPOLI</strong>
                        <small>Sistem Data Mahasiswa Poliwangi</small>
                    </span>
                </div>

                <span class="eyebrow">Panel Data</span>
                <h1>Masuk ke panel data</h1>
                <p class="muted">Gunakan akun demo yang tersedia atau masukkan akun Anda sendiri.</p>

                <form id="loginForm" class="stack" novalidate>
                    <label class="field">
                        <span>Email</span>
                        <input id="loginEmail" type="email" autocomplete="username" placeholder="nama@email.com">
                    </label>

                    <label class="field">
                        <span>Password</span>
                        <input id="loginPassword" type="password" autocomplete="current-password" placeholder="Masukkan password">
                    </label>

                    <p id="loginError" class="form-error" hidden></p>

                    <button id="loginSubmit" class="btn btn-primary btn-block" type="submit">
                        <span data-icon="login"></span>
                        <span>Masuk</span>
                    </button>
                </form>

                <div class="divider"><span>Akun demo</span></div>

                <div class="demo-grid">
                    <button type="button" class="demo-card" data-email="admin@poliwangi.ac.id" data-password="password">
                        <strong>Administrator</strong>
                        <span>admin@poliwangi.ac.id</span>
                        <em>Akses penuh</em>
                    </button>
                    <button type="button" class="demo-card" data-email="operator@poliwangi.ac.id" data-password="password">
                        <strong>Operator Akademik</strong>
                        <span>operator@poliwangi.ac.id</span>
                        <em>Tanpa hapus data</em>
                    </button>
                    <button type="button" class="demo-card" data-email="mahasiswa@poliwangi.ac.id" data-password="password">
                        <strong>Mahasiswa</strong>
                        <span>mahasiswa@poliwangi.ac.id</span>
                        <em>Hanya data sendiri</em>
                    </button>
                </div>

                <p class="auth-foot">Autentikasi dan otorisasi menggunakan Laravel Sanctum.</p>
            </div>
        </section>

        <div id="appView" class="app-shell" hidden>
            <header class="topbar">
                <div class="topbar-inner">
                    <div class="brand">
                        <span class="brand-mark" data-icon="cap"></span>
                        <span class="brand-copy">
                            <strong>SIPOLI</strong>
                            <small>Data Mahasiswa Poliwangi</small>
                        </span>
                    </div>



                    <div class="user-area">
                        <span id="userInitial" class="avatar">A</span>
                        <span class="user-copy">
                            <strong id="userName">Pengguna</strong>
                            <small id="userRole">Peran</small>
                        </span>
                        <button id="logoutBtn" class="icon-btn" type="button" title="Keluar" aria-label="Keluar">
                            <span data-icon="logout"></span>
                        </button>
                    </div>
                </div>
            </header>

            <main class="main">
                <section id="studentsPanel" class="panel-view">
                    <div class="page-head">
                        <div>
                            <span class="eyebrow">Manajemen Data</span>
                            <h1>Data Mahasiswa</h1>
                            <p class="muted">Cari, filter, tambah, ubah, dan hapus data melalui API.</p>
                        </div>
                        <button id="addBtn" class="btn btn-primary" type="button">
                            <span data-icon="plus"></span>
                            <span>Tambah Mahasiswa</span>
                        </button>
                    </div>

                    <div class="stats-grid">
                        <article class="stat-card">
                            <span>Total data</span>
                            <strong id="statTotal">0</strong>
                            <small>Sesuai filter aktif</small>
                        </article>
                        <article class="stat-card">
                            <span>Aktif di halaman</span>
                            <strong id="statActive">0</strong>
                            <small>Status aktif pada halaman ini</small>
                        </article>
                        <article class="stat-card">
                            <span>Program studi</span>
                            <strong id="statPrograms">0</strong>
                            <small>Program unik pada halaman ini</small>
                        </article>
                        <article class="stat-card">
                            <span>Peran Anda</span>
                            <strong id="statRole" class="stat-role">-</strong>
                            <small id="statAbilities">0 ability aktif</small>
                        </article>
                    </div>

                    <div class="panel">
                        <div class="toolbar">
                            <label class="search-box">
                                <span data-icon="search"></span>
                                <input id="searchInput" type="search" placeholder="Cari NIM, nama, atau email" autocomplete="off">
                            </label>

                            <select id="statusFilter" aria-label="Filter status">
                                <option value="">Semua status</option>
                                <option value="aktif">Aktif</option>
                                <option value="cuti">Cuti</option>
                                <option value="lulus">Lulus</option>
                                <option value="drop_out">Drop Out</option>
                            </select>

                            <select id="programFilter" aria-label="Filter program studi">
                                <option value="">Semua program studi</option>
                                <option value="D4 Teknologi Rekayasa Perangkat Lunak">D4 Teknologi Rekayasa Perangkat Lunak</option>
                                <option value="D4 Teknologi Rekayasa Komputer">D4 Teknologi Rekayasa Komputer</option>
                                <option value="D4 Manajemen Bisnis Pariwisata">D4 Manajemen Bisnis Pariwisata</option>
                                <option value="D3 Administrasi Bisnis">D3 Administrasi Bisnis</option>
                            </select>

                            <input id="angkatanFilter" type="number" min="2000" max="2100" placeholder="Angkatan" aria-label="Filter angkatan">

                            <button id="resetFilter" class="btn btn-ghost" type="button">
                                <span data-icon="refresh"></span>
                                <span>Reset</span>
                            </button>
                        </div>

                        <div id="tableWrap" class="table-wrap">
                            <table id="studentTable" class="data-table">
                                <thead>
                                    <tr>
                                        <th>NIM</th>
                                        <th>Mahasiswa</th>
                                        <th>Program Studi</th>
                                        <th>Angkatan</th>
                                        <th>Status</th>
                                        <th class="actions-col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="studentRows"></tbody>
                            </table>

                            <div id="emptyState" class="empty-state" hidden>
                                <span class="empty-icon" data-icon="inbox"></span>
                                <h3>Belum ada data</h3>
                                <p>Ubah kata kunci atau filter, lalu coba lagi.</p>
                            </div>

                            <div id="loadingState" class="loading-state" hidden>
                                <span class="spinner" aria-hidden="true"></span>
                                <span>Memuat data mahasiswa</span>
                            </div>
                        </div>

                        <div class="pager">
                            <span id="pagerInfo" class="muted">Belum ada data.</span>
                            <div class="pager-actions">
                                <button id="prevPage" class="btn btn-ghost btn-small" type="button">Sebelumnya</button>
                                <button id="nextPage" class="btn btn-ghost btn-small" type="button">Berikutnya</button>
                            </div>
                        </div>
                    </div>

                    <p id="permissionNote" class="hint"></p>
                </section>
            </main>

            <footer class="app-foot">
                <span>SIPOLI - Sistem Data Mahasiswa Poliwangi</span>
                <span>Laravel, Sanctum, SQLite</span>
            </footer>
        </div>

        <div id="studentModal" class="modal" hidden>
            <div class="modal-backdrop" data-close-modal="studentModal"></div>
            <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="studentModalTitle">
                <header class="modal-head">
                    <div>
                        <span class="eyebrow">Formulir Data</span>
                        <h2 id="studentModalTitle">Tambah Data Mahasiswa</h2>
                    </div>
                    <button class="icon-btn" type="button" data-close-modal="studentModal" aria-label="Tutup">
                        <span data-icon="close"></span>
                    </button>
                </header>

                <form id="studentForm" novalidate>
                    <div class="form-grid">
                        <label class="field">
                            <span>NIM</span>
                            <input id="fieldNim" name="nim" type="text" maxlength="20" placeholder="Contoh: 2024000001">
                            <small class="field-error" data-error-for="nim"></small>
                        </label>

                        <label class="field">
                            <span>Nama lengkap</span>
                            <input id="fieldNama" name="nama" type="text" maxlength="100" placeholder="Nama mahasiswa">
                            <small class="field-error" data-error-for="nama"></small>
                        </label>

                        <label class="field">
                            <span>Email</span>
                            <input id="fieldEmail" name="email" type="email" maxlength="255" placeholder="nama@email.com">
                            <small class="field-error" data-error-for="email"></small>
                        </label>

                        <label class="field">
                            <span>Program studi</span>
                            <select id="fieldProgram" name="program_studi">
                                <option value="D4 Teknologi Rekayasa Perangkat Lunak">D4 Teknologi Rekayasa Perangkat Lunak</option>
                                <option value="D4 Teknologi Rekayasa Komputer">D4 Teknologi Rekayasa Komputer</option>
                                <option value="D4 Manajemen Bisnis Pariwisata">D4 Manajemen Bisnis Pariwisata</option>
                                <option value="D3 Administrasi Bisnis">D3 Administrasi Bisnis</option>
                            </select>
                            <small class="field-error" data-error-for="program_studi"></small>
                        </label>

                        <label class="field">
                            <span>Angkatan</span>
                            <input id="fieldAngkatan" name="angkatan" type="number" min="2000" max="2100" placeholder="2024">
                            <small class="field-error" data-error-for="angkatan"></small>
                        </label>

                        <label class="field">
                            <span>Jenis kelamin</span>
                            <select id="fieldGender" name="jenis_kelamin">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            <small class="field-error" data-error-for="jenis_kelamin"></small>
                        </label>

                        <label class="field">
                            <span>Nomor HP</span>
                            <input id="fieldPhone" name="no_hp" type="text" maxlength="20" placeholder="081234567890">
                            <small class="field-error" data-error-for="no_hp"></small>
                        </label>

                        <label class="field">
                            <span>IPK</span>
                            <input id="fieldIpk" name="ipk" type="number" min="0" max="4" step="0.01" placeholder="3.50">
                            <small class="field-error" data-error-for="ipk"></small>
                        </label>

                        <label class="field">
                            <span>Status</span>
                            <select id="fieldStatus" name="status">
                                <option value="aktif">Aktif</option>
                                <option value="cuti">Cuti</option>
                                <option value="lulus">Lulus</option>
                                <option value="drop_out">Drop Out</option>
                            </select>
                            <small class="field-error" data-error-for="status"></small>
                        </label>

                        <label class="field field-wide">
                            <span>Alamat</span>
                            <textarea id="fieldAddress" name="alamat" rows="3" maxlength="500" placeholder="Alamat lengkap"></textarea>
                            <small class="field-error" data-error-for="alamat"></small>
                        </label>
                    </div>

                    <p id="studentFormError" class="form-error" hidden></p>

                    <div class="modal-actions">
                        <button class="btn btn-ghost" type="button" data-close-modal="studentModal">Batal</button>
                        <button id="saveStudentBtn" class="btn btn-primary" type="submit">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="detailModal" class="modal" hidden>
            <div class="modal-backdrop" data-close-modal="detailModal"></div>
            <div class="modal-card modal-card-wide" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
                <header class="modal-head">
                    <div>
                        <span class="eyebrow">Detail Data</span>
                        <h2 id="detailModalTitle">Detail Mahasiswa</h2>
                    </div>
                    <button class="icon-btn" type="button" data-close-modal="detailModal" aria-label="Tutup">
                        <span data-icon="close"></span>
                    </button>
                </header>

                <dl class="detail-grid">
                    <div><dt>NIM</dt><dd id="detailNim">-</dd></div>
                    <div><dt>Nama</dt><dd id="detailNama">-</dd></div>
                    <div><dt>Email</dt><dd id="detailEmail">-</dd></div>
                    <div><dt>Program studi</dt><dd id="detailProgram">-</dd></div>
                    <div><dt>Angkatan</dt><dd id="detailAngkatan">-</dd></div>
                    <div><dt>Jenis kelamin</dt><dd id="detailGender">-</dd></div>
                    <div><dt>Nomor HP</dt><dd id="detailPhone">-</dd></div>
                    <div><dt>IPK</dt><dd id="detailIpk">-</dd></div>
                    <div><dt>Status</dt><dd id="detailStatus">-</dd></div>
                    <div class="detail-wide"><dt>Alamat</dt><dd id="detailAddress">-</dd></div>
                    <div><dt>Dibuat</dt><dd id="detailCreated">-</dd></div>
                    <div><dt>Diperbarui</dt><dd id="detailUpdated">-</dd></div>
                </dl>

                <div class="modal-actions">
                    <button class="btn btn-ghost" type="button" data-close-modal="detailModal">Tutup</button>
                </div>
            </div>
        </div>

        <div id="deleteModal" class="modal" hidden>
            <div class="modal-backdrop" data-close-modal="deleteModal"></div>
            <div class="modal-card modal-card-small" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
                <header class="modal-head">
                    <div>
                        <span class="eyebrow">Konfirmasi</span>
                        <h2 id="deleteModalTitle">Hapus Data Mahasiswa</h2>
                    </div>
                    <button class="icon-btn" type="button" data-close-modal="deleteModal" aria-label="Tutup">
                        <span data-icon="close"></span>
                    </button>
                </header>

                <p class="muted">Data <strong id="deleteName">-</strong> dengan NIM <strong id="deleteNim">-</strong> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>

                <p id="deleteError" class="form-error" hidden></p>

                <div class="modal-actions">
                    <button class="btn btn-ghost" type="button" data-close-modal="deleteModal">Batal</button>
                    <button id="confirmDeleteBtn" class="btn btn-danger" type="button">Hapus Data</button>
                </div>
            </div>
        </div>

        <script src="{{ asset('js/ui.js') }}"></script>
    </body>
</html>
