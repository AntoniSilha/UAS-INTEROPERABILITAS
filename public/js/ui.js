const API_BASE = document.body.dataset.apiBase || "/api";
const TOKEN_KEY = "sipoli_ui_token";
const PROGRAMS = [
    "D4 Teknologi Rekayasa Perangkat Lunak",
    "D4 Teknologi Rekayasa Komputer",
    "D4 Manajemen Bisnis Pariwisata",
    "D3 Administrasi Bisnis",
];

const ICONS = {
    cap: '<path d="m2 9 10-5 10 5-10 5-10-5Z"/><path d="M6 11v4c0 1.6 2.7 3 6 3s6-1.4 6-3v-4"/><path d="M22 9v5"/>',
    login: '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/>',
    logout: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
    search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    plus: '<path d="M12 5v14"/><path d="M5 12h14"/>',
    refresh: '<path d="M20 11a8 8 0 1 0-2.3 5.7"/><path d="M20 4v7h-7"/>',
    inbox: '<path d="m4 13 3-8h10l3 8"/><path d="M4 13h5l1 2h4l1-2h5v6H4v-6Z"/>',
    close: '<path d="m6 6 12 12"/><path d="M18 6 6 18"/>',
    eye: '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/>',
    edit: '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
    trash: '<path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 15h10l1-15"/><path d="M10 11v6"/><path d="M14 11v6"/>',
    clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
};

const state = {
    token: sessionStorage.getItem(TOKEN_KEY) || "",
    user: null,
    students: [],
    meta: { current_page: 1, last_page: 1, total: 0, per_page: 10 },
    filters: { search: "", status: "", program_studi: "", angkatan: "", page: 1 },
    editing: null,
    deleting: null,
};

let loadSequence = 0;
let searchTimer = null;
let toastTimer = null;

function $(selector, root = document) {
    return root.querySelector(selector);
}

function $$(selector, root = document) {
    return Array.from(root.querySelectorAll(selector));
}

function icon(name, size = 18) {
    const body = ICONS[name] || ICONS.clock;
    return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${body}</svg>`;
}

function initIcons() {
    $$("[data-icon]").forEach((element) => {
        element.innerHTML = icon(element.dataset.icon, Number(element.dataset.iconSize) || 18);
    });
}

function escapeHtml(value) {
    return String(value ?? "").replace(/[&<>"']/g, (character) => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;",
    }[character]));
}

function showToast(message, type = "success") {
    const toast = $("#toast");
    toast.textContent = message;
    toast.className = `toast is-visible${type === "error" ? " is-error" : ""}`;
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
        toast.className = "toast";
    }, 3800);
}

async function api(path, options = {}) {
    const {
        method = "GET",
        body,
        auth = true,
        token = state.token,
        headers: extraHeaders = {},
    } = options;

    const headers = { Accept: "application/json", ...extraHeaders };
    if (body !== undefined) {
        headers["Content-Type"] = "application/json";
    }
    if (auth && token) {
        headers.Authorization = `Bearer ${token}`;
    }

    let response;
    try {
        response = await fetch(`${API_BASE}${path}`, {
            method,
            headers,
            body: body === undefined ? undefined : JSON.stringify(body),
        });
    } catch (error) {
        throw new Error("Tidak dapat terhubung ke server.");
    }

    const text = await response.text();
    let data = null;
    if (text) {
        try {
            data = JSON.parse(text);
        } catch (error) {
            data = { message: text };
        }
    }

    return { ok: response.ok, status: response.status, data };
}

function can(ability) {
    return Array.isArray(state.user?.abilities) && state.user.abilities.includes(ability);
}

function handleUnauthorized() {
    clearSession();
    showLogin();
    showToast("Sesi berakhir. Silakan masuk kembali.", "error");
}

function clearSession() {
    state.token = "";
    state.user = null;
    state.students = [];
    state.meta = { current_page: 1, last_page: 1, total: 0, per_page: 10 };
    state.filters = { search: "", status: "", program_studi: "", angkatan: "", page: 1 };
    sessionStorage.removeItem(TOKEN_KEY);
}

function showLogin() {
    $("#appView").hidden = true;
    $("#loginView").hidden = false;
    $("#loginError").hidden = true;
    $("#loginPassword").value = "";
}

function showApp() {
    $("#loginView").hidden = true;
    $("#appView").hidden = false;
    $("#userName").textContent = state.user.name;
    $("#userRole").textContent = state.user.role_label;
    $("#userInitial").textContent = (state.user.name || "?").trim().charAt(0).toUpperCase();
    $("#statRole").textContent = state.user.role_label;
    $("#statAbilities").textContent = `${state.user.abilities.length} ability aktif`;
    $("#addBtn").hidden = !can("students:create");
    $("#permissionNote").textContent = permissionText();
}

function permissionText() {
    if (can("students:delete")) {
        return "Peran Administrator: dapat melihat, menambah, mengubah, dan menghapus data mahasiswa.";
    }
    if (can("students:update")) {
        return "Peran Operator Akademik: dapat melihat, menambah, dan mengubah data, tetapi tidak dapat menghapus data.";
    }
    return "Peran Mahasiswa: hanya dapat melihat data mahasiswa milik sendiri.";
}

async function boot() {
    if (!state.token) {
        showLogin();
        return;
    }

    try {
        const response = await api("/auth/me");
        if (!response.ok) {
            clearSession();
            showLogin();
            return;
        }

        state.user = {
            ...response.data.data,
            abilities: response.data.abilities || response.data.data.abilities || [],
        };
        showApp();
        await loadStudents();
    } catch (error) {
        clearSession();
        showLogin();
        showToast(error.message, "error");
    }
}

async function handleLogin(event) {
    event.preventDefault();

    const email = $("#loginEmail").value.trim();
    const password = $("#loginPassword").value;
    const submit = $("#loginSubmit");
    const label = submit.querySelector("span:last-child");
    const errorBox = $("#loginError");

    errorBox.hidden = true;

    if (!email || !password) {
        errorBox.textContent = "Email dan password wajib diisi.";
        errorBox.hidden = false;
        return;
    }

    submit.disabled = true;
    label.textContent = "Memproses...";

    try {
        const response = await api("/auth/login", {
            method: "POST",
            auth: false,
            body: { email, password, device_name: "ui-panel" },
        });

        if (response.ok) {
            state.token = response.data.token;
            sessionStorage.setItem(TOKEN_KEY, state.token);
            state.user = {
                ...response.data.data,
                abilities: response.data.data.abilities || [],
            };
            $("#loginPassword").value = "";
            showApp();
            await loadStudents();
            showToast(`Login berhasil. Selamat datang, ${state.user.name}.`);
            return;
        }

        if (response.status === 422) {
            errorBox.textContent = response.data?.errors?.email?.[0] || "Email atau password salah.";
        } else {
            errorBox.textContent = response.data?.message || "Login gagal. Coba lagi.";
        }
        errorBox.hidden = false;
    } catch (error) {
        errorBox.textContent = error.message;
        errorBox.hidden = false;
    } finally {
        submit.disabled = false;
        label.textContent = "Masuk";
    }
}

async function handleLogout() {
    try {
        await api("/auth/logout", { method: "POST" });
    } catch (error) {
        // Token lokal tetap dibersihkan meskipun permintaan logout gagal.
    }

    clearSession();
    showLogin();
    showToast("Anda telah keluar.");
}

function filtersToQuery() {
    const params = new URLSearchParams({
        page: String(state.filters.page),
        per_page: "10",
    });

    if (state.filters.search) {
        params.set("search", state.filters.search);
    }
    if (state.filters.status) {
        params.set("status", state.filters.status);
    }
    if (state.filters.program_studi) {
        params.set("program_studi", state.filters.program_studi);
    }
    if (state.filters.angkatan) {
        params.set("angkatan", state.filters.angkatan);
    }

    return params.toString();
}

async function loadStudents() {
    const sequence = ++loadSequence;
    setLoading(true);

    try {
        const response = await api(`/students?${filtersToQuery()}`);

        if (response.status === 401) {
            handleUnauthorized();
            return;
        }

        if (!response.ok) {
            showToast(response.data?.message || "Gagal memuat data mahasiswa.", "error");
            return;
        }

        if (sequence !== loadSequence) {
            return;
        }

        state.students = response.data.data || [];
        state.meta = response.data.meta || {
            current_page: 1,
            last_page: 1,
            total: state.students.length,
            per_page: 10,
        };

        renderStudents();
        renderPager();
        updateStats();
    } catch (error) {
        showToast(error.message, "error");
    } finally {
        if (sequence === loadSequence) {
            setLoading(false);
        }
    }
}

function setLoading(isLoading) {
    $("#loadingState").hidden = !isLoading;

    if (isLoading) {
        $("#emptyState").hidden = true;
        $("#studentTable").hidden = true;
    }
}

function renderStudents() {
    const table = $("#studentTable");
    const tbody = $("#studentRows");
    const empty = $("#emptyState");

    if (!state.students.length) {
        tbody.innerHTML = "";
        table.hidden = true;
        empty.hidden = false;
        return;
    }

    table.hidden = false;
    empty.hidden = true;

    tbody.innerHTML = state.students.map((student) => {
        const actions = [
            `<button class="icon-btn" type="button" data-action="detail" data-id="${student.id}" title="Lihat detail" aria-label="Lihat detail">${icon("eye")}</button>`,
        ];

        if (can("students:update")) {
            actions.push(`<button class="icon-btn" type="button" data-action="edit" data-id="${student.id}" title="Ubah data" aria-label="Ubah data">${icon("edit")}</button>`);
        }

        if (can("students:delete")) {
            actions.push(`<button class="icon-btn danger" type="button" data-action="delete" data-id="${student.id}" title="Hapus data" aria-label="Hapus data">${icon("trash")}</button>`);
        }

        return `
            <tr>
                <td><span class="nim">${escapeHtml(student.nim)}</span></td>
                <td>
                    <div class="student-name">${escapeHtml(student.nama)}</div>
                    <div class="student-email">${escapeHtml(student.email)}</div>
                </td>
                <td>${escapeHtml(student.program_studi)}</td>
                <td>${escapeHtml(student.angkatan)}</td>
                <td>${statusBadge(student.status, student.status_label)}</td>
                <td><div class="row-actions">${actions.join("")}</div></td>
            </tr>
        `;
    }).join("");
}

function statusBadge(status, label) {
    const safeStatus = ["aktif", "cuti", "lulus", "drop_out"].includes(status) ? status : "drop_out";
    return `<span class="status status-${safeStatus}">${escapeHtml(label || status)}</span>`;
}

function renderPager() {
    const current = Number(state.meta.current_page || 1);
    const last = Number(state.meta.last_page || 1);
    const total = Number(state.meta.total || 0);

    $("#pagerInfo").textContent = total
        ? `Halaman ${current} dari ${last}. ${total} data ditemukan.`
        : "Belum ada data.";

    $("#prevPage").disabled = current <= 1;
    $("#nextPage").disabled = current >= last;
}

function updateStats() {
    const active = state.students.filter((student) => student.status === "aktif").length;
    const programs = new Set(state.students.map((student) => student.program_studi)).size;

    $("#statTotal").textContent = String(state.meta.total ?? state.students.length);
    $("#statActive").textContent = String(active);
    $("#statPrograms").textContent = String(programs);
}

function resetFilters() {
    state.filters = { search: "", status: "", program_studi: "", angkatan: "", page: 1 };
    $("#searchInput").value = "";
    $("#statusFilter").value = "";
    $("#programFilter").value = "";
    $("#angkatanFilter").value = "";
    loadStudents();
}

function openStudentModal(student = null) {
    state.editing = student;
    clearFormErrors();

    $("#studentModalTitle").textContent = student ? "Ubah Data Mahasiswa" : "Tambah Data Mahasiswa";
    $("#fieldNim").value = student?.nim || "";
    $("#fieldNama").value = student?.nama || "";
    $("#fieldEmail").value = student?.email || "";
    $("#fieldProgram").value = student?.program_studi || PROGRAMS[0];
    $("#fieldAngkatan").value = student?.angkatan || new Date().getFullYear();
    $("#fieldGender").value = student?.jenis_kelamin || "L";
    $("#fieldPhone").value = student?.no_hp || "";
    $("#fieldIpk").value = student?.ipk ?? "";
    $("#fieldStatus").value = student?.status || "aktif";
    $("#fieldAddress").value = student?.alamat || "";

    openModal("studentModal");
    window.setTimeout(() => $("#fieldNim").focus(), 50);
}

function readStudentForm() {
    const value = (id) => $(`#${id}`).value.trim();

    return {
        nim: value("fieldNim"),
        nama: value("fieldNama"),
        email: value("fieldEmail"),
        program_studi: value("fieldProgram"),
        angkatan: value("fieldAngkatan"),
        jenis_kelamin: value("fieldGender"),
        no_hp: value("fieldPhone") || null,
        alamat: value("fieldAddress") || null,
        ipk: value("fieldIpk") === "" ? null : value("fieldIpk"),
        status: value("fieldStatus"),
    };
}

function clearFormErrors() {
    $$("[data-error-for]").forEach((element) => {
        element.textContent = "";
    });
    $$("#studentForm .is-invalid").forEach((element) => {
        element.classList.remove("is-invalid");
    });
    const errorBox = $("#studentFormError");
    errorBox.textContent = "";
    errorBox.hidden = true;
}

function renderFormErrors(errors) {
    clearFormErrors();

    Object.entries(errors || {}).forEach(([field, messages]) => {
        const errorElement = $(`[data-error-for="${field}"]`);
        if (!errorElement) {
            return;
        }

        errorElement.textContent = Array.isArray(messages) ? messages[0] : String(messages);
        const input = errorElement.closest(".field")?.querySelector("input, select, textarea");
        if (input) {
            input.classList.add("is-invalid");
        }
    });

    const errorBox = $("#studentFormError");
    errorBox.textContent = "Periksa kembali field yang ditandai.";
    errorBox.hidden = false;
}

async function saveStudent(event) {
    event.preventDefault();

    const button = $("#saveStudentBtn");
    const payload = readStudentForm();
    const isEditing = Boolean(state.editing);
    const originalLabel = isEditing ? "Simpan Perubahan" : "Simpan Data";

    button.disabled = true;
    button.textContent = "Menyimpan...";

    try {
        const response = isEditing
            ? await api(`/students/${state.editing.id}`, { method: "PATCH", body: payload })
            : await api("/students", { method: "POST", body: payload });

        if (response.ok) {
            closeModal("studentModal");
            showToast(isEditing ? "Data mahasiswa berhasil diperbarui." : "Data mahasiswa berhasil ditambahkan.");
            state.editing = null;
            await loadStudents();
            return;
        }

        if (response.status === 401) {
            handleUnauthorized();
            return;
        }

        if (response.status === 422) {
            renderFormErrors(response.data?.errors || {});
            showToast("Validasi gagal. Periksa kembali data yang diisi.", "error");
            return;
        }

        if (response.status === 403) {
            showToast("Otorisasi ditolak. Peran Anda tidak dapat melakukan tindakan ini.", "error");
            return;
        }

        showToast(response.data?.message || "Gagal menyimpan data mahasiswa.", "error");
    } catch (error) {
        showToast(error.message, "error");
    } finally {
        button.disabled = false;
        button.textContent = originalLabel;
    }
}

function openDetail(student) {
    const gender = student.jenis_kelamin === "L" ? "Laki-laki" : student.jenis_kelamin === "P" ? "Perempuan" : "-";

    $("#detailNim").textContent = student.nim;
    $("#detailNama").textContent = student.nama;
    $("#detailEmail").textContent = student.email;
    $("#detailProgram").textContent = student.program_studi;
    $("#detailAngkatan").textContent = String(student.angkatan);
    $("#detailGender").textContent = gender;
    $("#detailPhone").textContent = student.no_hp || "-";
    $("#detailIpk").textContent = student.ipk ?? "-";
    $("#detailStatus").textContent = student.status_label || student.status;
    $("#detailAddress").textContent = student.alamat || "-";
    $("#detailCreated").textContent = formatDate(student.created_at);
    $("#detailUpdated").textContent = formatDate(student.updated_at);

    openModal("detailModal");
}

function openDelete(student) {
    state.deleting = student;
    $("#deleteName").textContent = student.nama;
    $("#deleteNim").textContent = student.nim;
    $("#deleteError").hidden = true;
    openModal("deleteModal");
}

async function confirmDelete() {
    if (!state.deleting) {
        return;
    }

    const button = $("#confirmDeleteBtn");
    const target = state.deleting;

    button.disabled = true;
    button.textContent = "Menghapus...";

    try {
        const response = await api(`/students/${target.id}`, { method: "DELETE" });

        if (response.ok) {
            closeModal("deleteModal");
            state.deleting = null;
            showToast(`Data ${target.nama} berhasil dihapus.`);

            if (state.students.length === 1 && state.filters.page > 1) {
                state.filters.page -= 1;
            }

            await loadStudents();
            return;
        }

        if (response.status === 401) {
            handleUnauthorized();
            return;
        }

        if (response.status === 403) {
            $("#deleteError").textContent = "Otorisasi ditolak. Penghapusan hanya dapat dilakukan Administrator.";
            $("#deleteError").hidden = false;
            return;
        }

        $("#deleteError").textContent = response.data?.message || "Gagal menghapus data mahasiswa.";
        $("#deleteError").hidden = false;
    } catch (error) {
        $("#deleteError").textContent = error.message;
        $("#deleteError").hidden = false;
    } finally {
        button.disabled = false;
        button.textContent = "Hapus Data";
    }
}

function formatDate(value) {
    if (!value) {
        return "-";
    }

    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return "-";
    }

    return date.toLocaleString("id-ID", { dateStyle: "medium", timeStyle: "short" });
}

function openModal(id) {
    $(`#${id}`).hidden = false;
    document.body.classList.add("modal-open");
}

function closeModal(id) {
    $(`#${id}`).hidden = true;

    if (!$$(".modal").some((modal) => !modal.hidden)) {
        document.body.classList.remove("modal-open");
    }
}

function bindEvents() {
    $("#loginForm").addEventListener("submit", handleLogin);
    $("#logoutBtn").addEventListener("click", handleLogout);

    $$(".demo-card").forEach((card) => {
        card.addEventListener("click", () => {
            $("#loginEmail").value = card.dataset.email;
            $("#loginPassword").value = card.dataset.password;
            $("#loginEmail").focus();
        });
    });

    $("#addBtn").addEventListener("click", () => openStudentModal());

    let debounce = null;
    $("#searchInput").addEventListener("input", (event) => {
        window.clearTimeout(debounce);
        const value = event.target.value.trim();
        debounce = window.setTimeout(() => {
            state.filters.search = value;
            state.filters.page = 1;
            loadStudents();
        }, 350);
    });

    $("#statusFilter").addEventListener("change", (event) => {
        state.filters.status = event.target.value;
        state.filters.page = 1;
        loadStudents();
    });

    $("#programFilter").addEventListener("change", (event) => {
        state.filters.program_studi = event.target.value;
        state.filters.page = 1;
        loadStudents();
    });

    $("#angkatanFilter").addEventListener("change", (event) => {
        state.filters.angkatan = event.target.value;
        state.filters.page = 1;
        loadStudents();
    });

    $("#resetFilter").addEventListener("click", resetFilters);

    $("#prevPage").addEventListener("click", () => {
        if (Number(state.meta.current_page) > 1) {
            state.filters.page = Number(state.meta.current_page) - 1;
            loadStudents();
        }
    });

    $("#nextPage").addEventListener("click", () => {
        if (Number(state.meta.current_page) < Number(state.meta.last_page)) {
            state.filters.page = Number(state.meta.current_page) + 1;
            loadStudents();
        }
    });

    $("#studentRows").addEventListener("click", (event) => {
        const button = event.target.closest("button[data-action]");
        if (!button) {
            return;
        }

        const student = state.students.find((item) => String(item.id) === String(button.dataset.id));
        if (!student) {
            return;
        }

        if (button.dataset.action === "detail") {
            openDetail(student);
        } else if (button.dataset.action === "edit") {
            openStudentModal(student);
        } else if (button.dataset.action === "delete") {
            openDelete(student);
        }
    });

    $("#studentForm").addEventListener("submit", saveStudent);
    $("#confirmDeleteBtn").addEventListener("click", confirmDelete);

    $$("[data-close-modal]").forEach((element) => {
        element.addEventListener("click", () => closeModal(element.dataset.closeModal));
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            ["studentModal", "detailModal", "deleteModal"].forEach(closeModal);
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {
    initIcons();
    bindEvents();
    boot();
});
