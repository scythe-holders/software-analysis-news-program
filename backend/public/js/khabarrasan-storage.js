//
(() => {
    "use strict";
    // A bearer token is kept in localStorage only when the API returns one.
    // Laravel's own session and XSRF cookies remain managed by the server.
    const TOKEN_KEY = "khabarrasan_auth_token_v1";
    function readToken() {
        try { return localStorage.getItem(TOKEN_KEY); } catch { return null; }
    }
    function saveToken(token) {
        try {
            if (token) localStorage.setItem(TOKEN_KEY, token);
            else localStorage.removeItem(TOKEN_KEY);
        } catch (error) {
            console.warn("Browser storage is unavailable; login may not survive a refresh.", error);
        }
    }
    let authToken = readToken();
    function getCookie(name) {
        const cookie = document.cookie
            .split(";")
            .map((row) => row.trim())
            .find((row) => row.startsWith(name + "="));

        if (!cookie) return null;
        try { return decodeURIComponent(cookie.substring(name.length + 1)); }
        catch { return null; }
    }

    // This cookie stores only a display preference, never authentication data.
    function setPreferenceCookie(name, value) {
        const secure = location.protocol === "https:" ? "; Secure" : "";
        document.cookie = `${name}=${encodeURIComponent(value)}; Max-Age=31536000; Path=/; SameSite=Lax${secure}`;
    }

    async function apiRequest(endpoint, options = {}) {
        const method = options.method || "GET";

        const headers = {
            Accept: "application/json",
        };
        if (authToken) {
            headers["Authorization"] = `Bearer ${authToken}`;
        }

        // Obtain Laravel's CSRF cookie before changing data.
        if (!["GET", "HEAD", "OPTIONS"].includes(method)) {
            await fetch("/sanctum/csrf-cookie", {
                credentials: "same-origin",
            });

            const token = getCookie("XSRF-TOKEN");

            if (token) {
                headers["X-XSRF-TOKEN"] = token;
            }
        }

        let body;

        if (options.body instanceof FormData) {
            body = options.body;
        } else if (options.body !== undefined) {
            headers["Content-Type"] = "application/json";

            body = JSON.stringify(options.body);
        }

        const response = await fetch(`/api/${endpoint}`, {
            method,

            credentials: "same-origin",

            headers,

            body,
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            const error = new Error(result.message || `Request failed: ${response.status}`);
            error.status = response.status;
            throw error;
        }

        return result;
    }
   async function refreshReportList() {
    const endpoint = session.role === "admin"
        ? "admin/reports"
        : "my-reports";

    const result = await apiRequest(endpoint);

    const list = Array.isArray(result)
        ? result
        : (result.reports ?? result.data);

    if (!Array.isArray(list)) {
        throw new Error("The reports API did not return a reports array.");
    }

    reports = list.map((report) => ({
        ...report,
        files: Array.isArray(report.files) ? report.files : [],
        author: report.author ?? report.user?.name ?? ""
    }));
}
    async function loadReports() {
        // Admins see all reports; other users see their own.
        const endpoint =
            session.role === "admin" ? "admin/reports" : "my-reports";

        const result = await apiRequest(endpoint);

        // Supports a plain array or a Laravel response with a data array.
        const list = Array.isArray(result)
    ? result
    : (result.reports ?? result.data);

        if (!Array.isArray(list)) {
            throw new Error("The reports API did not return a reports array.");
        }

       reports = list.map((report) => ({
    ...report,
    files: Array.isArray(report.files) ? report.files : [],
    author: report.author ?? report.user?.name ?? ""
}));
    }
    async function loadPublicData() {
    // Load these separately so a programs error does not prevent
    // the news from loading.
    const [programResult, newsResult] = await Promise.allSettled([
        apiGet("programs"),
        apiGet("public/news"),
    ]);

    if (programResult.status === "fulfilled") {
        programs = programResult.value;

        // Reset an old filter if its program no longer exists.
        if (
            publicFilter !== "all" &&
            !programs.some((program) => String(program.id) === publicFilter)
        ) {
            publicFilter = "all";
            setPreferenceCookie("khabarrasan_public_filter", publicFilter);
        }
    } else {
        console.error("Could not load programs:", programResult.reason);
    }

    if (newsResult.status === "fulfilled") {
        publicNews = newsResult.value;
    } else {
        publicNews = [];
        console.error("Could not load public news:", newsResult.reason);
        toast("Could not load public news: " + newsResult.reason.message);
    }

    render();
}
    async function loadUsers() {
        const result = await apiRequest("admin/users");

        if (!Array.isArray(result)) {
            throw new Error("The users API did not return a user list.");
        }

        users = result;
    }
    async function apiGet(endpoint) {
    const response = await fetch(`/api/${endpoint}`, {
        method: "GET",
        headers: {
            Accept: "application/json",
        },
    });

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || "API request failed");
    }

    // Accept an array or common Laravel response formats.
    const list = Array.isArray(result)
        ? result
        : (
            result?.data?.data ??
            result?.data ??
            result?.news ??
            result?.reports ??
            result?.programs
        );

    if (!Array.isArray(list)) {
        throw new Error(`The ${endpoint} API did not return a list.`);
    }

    return list;
}
    const icons = {
        home: '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
        send: '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        folder: '<path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        file: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
        shield: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
        users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        bell: '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
        chev: '<path d="m9 18 6-6-6-6"/>',
        arrow: '<path d="M5 12h14M12 5l7 7-7 7"/>',
        check: '<path d="M20 6 9 17l-5-5"/>',
        cross: '<path d="M18 6 6 18M6 6l12 12"/>',
        clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        upload: '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 17v3h16v-3"/>',
        edit: '<path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z"/>',
        eye: '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        logout: '<path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>',
        settings:
            '<path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/><path d="M3 12h2m14 0h2M12 3v2m0 14v2M5.6 5.6l1.4 1.4m10 10 1.4 1.4M18.4 5.6 17 7m-10 10-1.4 1.4"/>',
        image: '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        news: '<path d="M4 4h16v16H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="M7 8h6M7 12h6M16 8h2M16 12h2M7 16h11"/>',
        filter: '<path d="M4 7h16M7 12h10M10 17h4"/>',
        refresh:
            '<path d="M20 7v5h-5M4 17v-5h5"/><path d="M6 9a7 7 0 0 1 12-2l2 5M4 12l2 5a7 7 0 0 0 12-2"/>',
        trash: '<path d="M3 6h18M8 6V4h8v2M5 6l1 15h12l1-15M10 10v7M14 10v7"/>',
        search: '<circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/>',
        chart: '<path d="M3 20V4M3 20h18M8 17V9M13 17V5M18 17v-7"/>',
        menu: '<path d="M4 7h16M4 12h16M4 17h16"/>',
        mail: '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 6 10 8 10-8"/>',
        save: '<path d="M5 3h12l4 4v14H3V3z"/><path d="M7 3v7h10V3M7 21v-8h10v8"/>',
        sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        globe: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c5 5 5 13 0 18M12 3c-5 5-5 13 0 18"/>',
        lock: '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        badge: '<path d="M12 2 15 8l7 .9-5 5 1.2 7.1-6.2-3.3-6.2 3.3L7 13.9l-5-5L9 8z"/>',
    };
    const I = (n) =>
        `<svg class="lucide" viewBox="0 0 24 24" aria-hidden="true">${icons[n] || icons.file}</svg>`;
    let programs = [];
    let publicNews = [];
    const initialReports = [];
    const usersDefault = [];
    let reports = [],
        users = [],
       session = null,
        page = session
            ? session.role === "admin"
                ? "admin"
                : "dashboard"
            : "login",
        reportFilter = "all",
        reviewingId = null,
        reviewingPublic = false,
        editingId = null,
        publicFilter = getCookie("khabarrasan_public_filter") || "all",
        uploadFiles = [];
    function persist() {
        // Do not cache user records, report contents, passwords, or roles here.
        saveToken(authToken);
    }
    function safe(s) {
        return String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    }
    function status(t) {
        let map = {
            pending: ["pending", "در انتظار بررسی"],
            approved: ["approved", "منتشر شده"],
            rejected: ["rejected", "رد شده"],
            changes_requested: ["changes_requested", "نیاز به اصلاح"],
            removed: ["removed", "حذف شده"],
        };
        const [cls, label] = map[t] || map.pending;
        return `<span class="status ${cls}">${label}</span>`;
    }
    function pName(id) {
        return programs.find((x) => x.id === Number(id))?.name || "نامشخص";
    }
    function dateNow() {
        return new Intl.DateTimeFormat("fa-IR", {
            year: "numeric",
            month: "2-digit",
            day: "2-digit",
        }).format(new Date());
    }
    function toast(msg) {
        document.getElementById("toast-region").innerHTML =
            `<div class="toast">${I("check")} ${safe(msg)}</div>`;
        setTimeout(() => {
            document.getElementById("toast-region").innerHTML = "";
        }, 3200);
    }
  function go(next) {
    page = next;
    scrollTo(0, 0);
    render();

    // Get the latest news whenever the public page opens.
    if (next === "public") {
        loadPublicData();
    }
}
    function setSession(role) {
        session =
            role === "admin"
                ? { ...users.find((u) => u.role === "admin"), role: "admin" }
                : { ...users.find((u) => u.id === 2), role: "user" };
        persist();
        go(role === "admin" ? "admin" : "dashboard");
        toast("به نمونه تعاملی خوش آمدید");
    }
    function navBtn(route, label, icon, badge = "") {
        return `<button class="nav-item ${page === route ? "active" : ""}" data-go="${route}">${I(icon)}<span class="nav-label">${label}</span>${badge ? `<span class="nav-count">${badge}</span>` : ""}</button>`;
    }
    function renderSidebar() {
        if (!session) {
            document.getElementById("sidebar").innerHTML =
                `<div class="brand"><div class="brand-mark">${I("news")}</div><div><h2>خبررسان</h2><small>سامانه مردمی اخبار</small></div></div><div class="nav-caption">صفحه عمومی</div>${navBtn("public", "اخبار منتشرشده", "globe")}<div class="sidebar-bottom"><button class="button primary" data-go="login">ورود / ثبت‌نام</button></div>`;
            return;
        }
        const pending = reports.filter(
            (r) => r.status === "pending" && !r.deleted_at,
        ).length;
        document.getElementById("sidebar").innerHTML =
            `<div class="brand"><div class="brand-mark">${I("news")}</div><div><h2>خبررسان</h2><small>سامانه ارسال و انتشار خبر</small></div></div><div class="nav-caption">منوی اصلی</div>${navBtn(session.role === "admin" ? "admin" : "dashboard", "داشبورد", "home")}${navBtn("submit", "ارسال خبر جدید", "send")}${navBtn("reports", "آثار و درخواست‌های من", "folder")}${navBtn("public", "اخبار منتشرشده", "globe")}<div class="nav-caption">مدیریت و تنظیمات</div>${session.role === "admin" ? navBtn("admin", "مدیریت خبرها", "shield", pending) + navBtn("users", "مدیریت کاربران", "users") : ""}${navBtn("programs", "برنامه‌ها و بخش‌ها", "menu")}<div class="sidebar-bottom"><div class="mini-profile"><span class="avatar">${session.role === "admin" ? "م" : "س"}</span><div><strong>${safe(session.name)}</strong><small>${session.role === "admin" ? "مدیر سامانه" : "کاربر ثبت‌نام‌شده"}</small></div></div><button class="logout" id="logout">${I("logout")} خروج از حساب</button></div>`;
    }
    function header(title, sub, extra = "") {
        return `<header class="topbar"><div><h1>${title}</h1><p>${sub}</p></div><div class="top-actions">${extra}${session ? `<button class="square" title="اعلان‌ها" id="show-notifications">${I("bell")}</button><div class="user-chip"><span class="avatar">${session.role === "admin" ? "م" : "س"}</span><span>${safe(session.name)}</span></div>` : `<button class="button primary" data-go="login">${I("lock")} ورود / ثبت‌نام</button>`}</div></header>`;
    }
    function stat(label, value, icon, cls = "") {
        return `<div class="stat"><div><div class="stat-label">${label}</div><strong>${value}</strong></div><div class="stat-icon ${cls}">${I(icon)}</div></div>`;
    }
    function newsrow(r) {
        return `<div class="feed-item"><div class="feed-icon">${I("file")}</div><div class="feed-text"><strong>${safe(r.title)}</strong><small>${pName(r.program_id)} • ${safe(r.author)} • ${safe(r.created_at)}</small></div>${status(r.status)}</div>`;
    }
    function userDashboard() {
        const mine = reports.filter(
            (r) => r.user_id === session.id && !r.deleted_at,
        );
        const myApproved = mine.filter((r) => r.status === "approved").length;
        return `${header("داشبورد", "خوش آمدید! از اینجا خبرهای خود را ارسال و پیگیری کنید.")}<div class="hero"><div class="hero-content"><span class="hero-icon">${I("send")}</span> 
        <h2>صدای شهر خود باشید</h2><p>اتفاقات مهم اطراف خود را ثبت کنید، تصاویر را بارگذاری کنید و پس از تأیید مدیر، خبر شما برای همه منتشر می‌شود.</p>
        </div>
        <button class="button primary" data-go="submit">${I("send")} شروع ارسال خبر</button></div><div class="stats">${stat("گزارش‌های من", mine.length, "file")}${stat("منتشر شده", myApproved, "check", "green")}${stat("در انتظار بررسی", mine.filter((r) => r.status === "pending").length, "clock", "yellow")}${stat("نیازمند اصلاح", mine.filter((r) => r.status === "changes_requested").length, "edit", "blue")}</div>
        <div class="two-col wide"><section class="panel"><div class="panel-header"><h3>${I("news")} آخرین درخواست‌های من</h3><button class="view-link" data-go="reports">مشاهده همه ←</button>
        </div>
        <div class="panel-body">${mine.length ? mine.slice(0, 4).map(newsrow).join("") : empty("هنوز خبری ثبت نشده است.")}</div></section><section class="panel"><div class="panel-header"><h3>${I("send")} دسترسی سریع</h3></div>
        <div class="panel-body"><button class="quick-card" data-go="submit"><span class="quick-icon">${I("upload")}</span><span><strong>ارسال خبر</strong><small>خبر، عکس یا ویدیوی تازه ثبت کنید</small></span><span class="chev">${I("chev")}</span></button><button class="quick-card" data-go="reports"><span class="quick-icon">${I("clock")}</span><span><strong>پیگیری آثار من</strong>
        <small>نتیجه بررسی و درخواست اصلاح را ببینید</small></span><span class="chev">${I("chev")}</span></button></div>
        </section></div><div class="two-col section-gap"><section class="panel"><div class="panel-header"><h3>${I("bell")} تازه‌ترین اطلاعیه‌ها</h3>
        <button class="view-link" data-go="public">بیشتر</button></div><div class="panel-body">${[
            "خبرهای شما پس از بررسی و تأیید منتشر می‌شوند.",
            "هنگام ارسال خبر، عنوان و توضیحات دقیق بنویسید.",
            "در صورت درخواست اصلاح، خبر را ویرایش و دوباره ارسال کنید.",
        ]
            .map(
                (
                    x,
                ) => `<div class="feed-item"><div class="feed-icon">${I("bell")}</div><div class="feed-text">
        <strong>${x}</strong>
        </div></div>`,
            )
            .join("")}</div>
        </section>
        <section class="panel"><div class="panel-header"><h3>${I("chart")} مراحل انتشار خبر</h3></div>
        <div class="panel-body"><div class="info-card">۱. انتخاب بخش خبری و ارسال گزارش<br/>۲. بررسی توسط مدیر<br/>۳. تأیید و انتشار، یا بازگشت برای اصلاح<br/>۴. مشاهده خبر در صفحه عمومی</div>
        </div>
        </section>
        </div>`;
    }
    function adminDashboard() {
        const pending = reports.filter(
                (r) => r.status === "pending" && !r.deleted_at,
            ),
            approved = reports.filter(
                (r) => r.status === "approved" && !r.deleted_at,
            );
        return `${header("داشبورد مدیریت", "بررسی درخواست‌ها، مدیریت کاربران و انتشار خبرها.")}<div class="hero"><div class="hero-content"><span class="hero-icon">${I("shield")}</span><h2>مرکز مدیریت محتوای خبری</h2><p>خبرهای تازه را بررسی کنید، اصلاح بخواهید، خبر را تأیید یا رد کنید و حساب‌های مدیر را مدیریت کنید.</p></div>
        <button class="button primary" data-go="reports">${I("file")} همه درخواست‌ها</button></div><div class="stats">${stat("کل گزارش‌ها", reports.length, "news")}${stat("در انتظار بررسی", pending.length, "clock", "yellow")}${stat("خبرهای منتشر شده", approved.length, "check", "green")}${stat("کاربران فعال", users.length, "users", "blue")}</div>
        <div class="two-col wide"><section class="panel"><div class="panel-header"><h3>${I("shield")} صف بررسی خبرها</h3>
        <button class="view-link" data-go="reports">همه خبرها ←</button></div>
        <div class="panel-body">${
            pending.length
                ? pending
                      .slice(0, 4)
                      .map(
                          (r) =>
                              `<div class="review-mini"><div><strong>${safe(r.title)}</strong><p>${safe(r.author)} • ${pName(r.program_id)} • ${safe(r.created_at)}</p></div><button class="button small secondary" data-review="${r.id}">بررسی ${I("chev")}</button></div>`,
                      )
                      .join("")
                : empty("خبر جدیدی در صف بررسی نیست.")
        }</div></section><section class="panel"><div class="panel-header"><h3>${I("chart")} وضعیت انتشار خبرها</h3></div><div class="panel-body"><div class="chart-bars">${[45, 74, 56, 93, 64, 83, 77].map((v, i) => `<div class="bar" style="height:${v}%"></div>`).join("")}</div><div class="bar-labels"><span>شنبه</span><span>یک‌شنبه</span><span>دوشنبه</span><span>سه‌شنبه</span>
        <span>چهارشنبه</span><span>پنج‌شنبه</span><span>جمعه</span></div><p class="hint" style="margin-top:15px">نمودار نمونه برای نمایش ظاهر داشبورد است، نه آمار واقعی سامانه.</p></div></section></div><div class="two-col section-gap"><section class="panel"><div class="panel-header"><h3>${I("users")} مدیریت کاربران</h3></div><div class="panel-body"><div class="info-card"><strong>انتخاب مدیر از کاربران موجود</strong><br/>در بخش مدیریت کاربران، نقش هر کاربر را به «مدیر» تغییر دهید. حساب جدیدی لازم نیست.</div>
        <div style="margin-top:12px"><button class="button secondary" data-go="users">${I("users")} مشاهده کاربران</button></div></div></section><section class="panel"><div class="panel-header"><h3>${I("globe")} تازه‌ترین خبرهای منتشر شده</h3></div>
        <div class="panel-body">${approved.slice(0, 3).map(newsrow).join("") || empty("هنوز خبر منتشرشده‌ای وجود ندارد.")}</div>
        </section></div>`;
    }
    function empty(msg) {
        return `<div class="empty">${I("file")}<strong>${msg}</strong></div>`;
    }
    function submitPage() {
        const old = editingId
            ? reports.find(
                  (r) => r.id === editingId && r.user_id === session.id,
              )
            : null;
        return `${header(old ? "ویرایش و ارسال مجدد" : "ارسال خبر جدید", old ? "اصلاحات خواسته‌شده را اعمال و خبر را دوباره ارسال کنید." : "خبر خود را در یکی از بخش‌های خبری ثبت کنید.")}<div class="two-col wide"><section class="panel"><div class="panel-header"><h3>${I("edit")} اطلاعات گزارش</h3></div><div class="panel-body"><form id="submit-form"><div class="form-grid"><div class="field span2"><label>عنوان خبر <em>*</em></label><input class="control" name="title" placeholder="مثلاً: برگزاری جشنواره ورزشی در شهر" required maxlength="200" value="${safe(old?.title || "")}"/></div><div class="field"><label>بخش خبری <em>*</em></label><select class="control" name="program_id" required><option value="">انتخاب بخش خبری</option>${programs.map((p) => `<option value="${p.id}" ${old?.program_id === p.id ? "selected" : ""}>${p.name}</option>`).join("")}</select></div><div class="field"><label>نام نویسنده</label><input class="control" value="${safe(session.name)}" disabled/></div><div class="field span2"><label>متن و توضیحات خبر <em>*</em></label><textarea class="control textarea" name="summary" required minlength="20" placeholder="شرح کامل خبر، زمان، مکان و منبع اطلاعات را وارد کنید...">${safe(old?.summary || "")}</textarea><div class="hint">برای بررسی سریع‌تر، اطلاعات دقیق و قابل استناد بنویسید.</div></div><div class="field span2"><label>عکس یا ویدیوی پیوست (اختیاری)</label><label class="upload-zone" for="media-input">${I("upload")}<strong>برای انتخاب فایل کلیک کنید</strong><small>فرمت‌های پیشنهادی: JPG، PNG، MP4 — فقط نمایش نمونه، بدون آپلود واقعی</small><span id="file-names" class="file-names">${old?.files?.length ? "فایل‌های قبلی: " + old.files.map(safe).join("، ") : ""}</span></label><input type="file" id="media-input" accept="image/*,video/*" multiple style="display:none"/></div></div><div class="form-actions"><button class="button secondary" type="button" data-go="reports">انصراف</button><button class="button primary" type="submit">${I("send")} ${old ? "ارسال مجدد برای بررسی" : "ثبت و ارسال خبر"}</button></div></form></div></section><div><section class="panel"><div class="panel-header"><h3>${I("file")} راهنمای ارسال</h3></div><div class="panel-body"><div class="info-card"><strong>بعد از ثبت خبر چه اتفاقی می‌افتد؟</strong><br/>خبر با وضعیت «در انتظار بررسی» ذخیره می‌شود. مدیر می‌تواند خبر را تأیید، رد یا برای اصلاح برگرداند. فقط خبرهای تأییدشده در سایت عمومی نمایش داده می‌شوند.</div><h3 class="subheading">قوانین کوتاه ارسال</h3><p class="note">• عنوان روشن و دقیق بنویسید.<br/>• از انتشار اطلاعات نادرست خودداری کنید.<br/>• عکس‌ها و ویدیوهای مرتبط ضمیمه کنید.<br/>• برای اصلاحات، بخش «آثار من» را بررسی کنید.</p></div></section>${old?.feedback ? `<section class="panel section-gap"><div class="panel-header"><h3>${I("edit")} پیام مدیر</h3></div><div class="panel-body"><div class="info-card">${safe(old.feedback)}</div></div></section>` : ""}</div></div>`;
    }
    function reportsPage() {
        const admin = session.role === "admin",
            list = reports
                .filter(
                    (r) => !r.deleted_at && (admin || r.user_id === session.id),
                )
                .filter(
                    (r) => reportFilter === "all" || r.status === reportFilter,
                );
        return `${header(admin ? "گزارش‌های ارسالی" : "آثار و درخواست‌های من", admin ? "تمامی خبرهای ثبت‌شده و وضعیت بررسی آن‌ها." : "پیگیری گزارش‌ها، مشاهده بازخورد مدیر و اصلاح خبرها.", `<button class="button primary" data-go="submit">${I("send")} خبر جدید</button>`)}<section class="panel"><div class="panel-header"><h3>${I("filter")} فیلتر گزارش‌ها</h3></div><div class="panel-body"><div class="filters">${[
            ["all", "همه"],
            ["pending", "در انتظار بررسی"],
            ["changes_requested", "نیاز به اصلاح"],
            ["approved", "منتشر شده"],
            ["rejected", "رد شده"],
        ]
            .map(
                ([key, label]) =>
                    `<button class="filter ${reportFilter === key ? "active" : ""}" data-filter="${key}">${label}</button>`,
            )
            .join(
                "",
            )}</div><div class="table-wrap"><table class="data-table"><thead><tr><th>شناسه</th><th>عنوان خبر</th><th>بخش</th>${admin ? "<th>ارسال‌کننده</th>" : ""}<th>تاریخ</th><th>وضعیت</th><th>عملیات</th></tr></thead><tbody>${list.map((r) => `<tr><td>#${r.id}</td><td class="title-cell">${safe(r.title)}</td><td>${pName(r.program_id)}</td>${admin ? `<td>${safe(r.author)}</td>` : ""}<td>${safe(r.created_at)}</td><td>${status(r.status)}</td><td><button class="link-btn" data-review="${r.id}">${admin ? "بررسی / مشاهده" : r.status === "changes_requested" ? "اصلاح خبر" : "مشاهده"} ←</button></td></tr>`).join("") || `<tr><td colspan="7">${empty("گزارشی با این وضعیت پیدا نشد.")}</td></tr>`}</tbody></table></div></div></section>`;
    }
    function reviewPage() {
        if (reviewingPublic) {
    const article = publicNews.find(
        (item) => Number(item.id) === Number(reviewingId)
    );

    if (!article) {
        return `
            ${header("خبر پیدا نشد", "")}
            ${empty("این خبر در دسترس نیست.")}
            <button class="button secondary" data-go="public">
                بازگشت به اخبار
            </button>
        `;
    }

    return `
        ${header(
            "جزئیات خبر",
            pName(article.program_id),
            `<button class="button secondary" data-go="public">
                بازگشت به اخبار
            </button>`
        )}

        <section class="panel">
            <div class="panel-body">
                <h2 class="article-title">${safe(article.title)}</h2>

                <div class="article-meta">
                    ${safe(pName(article.program_id))}
                    &nbsp; • &nbsp;
                    ${safe(article.published_at ?? article.created_at ?? "")}
                </div>

                <p class="article-body">${safe(article.summary)}</p>
            </div>
        </section>
    `;
}
        const r = reports.find((r) => r.id === reviewingId);
        if (!r) return reportsPage();
        const admin = session?.role === "admin",
            my = !!session && r.user_id === session.id;
        return `${header(admin ? "بررسی خبر" : "جزئیات خبر", `شناسه خبر #${r.id} • ${pName(r.program_id)}`, `<button class="button secondary" data-go="reports">${I("arrow")} بازگشت</button>`)}<div class="two-col wide"><section class="panel"><div class="panel-header"><h3>${I("news")} متن خبر</h3>${status(r.status)}</div><div class="panel-body"><h2 class="article-title">${safe(r.title)}</h2><div class="article-meta">${I("users")} ${safe(r.author)} &nbsp; • &nbsp; ${pName(r.program_id)} &nbsp; • &nbsp; ${safe(r.created_at)}</div><p class="article-body">${safe(r.summary)}</p><div class="review-media">${I("image")}<p>${r.files.length ? `پیوست‌ها: ${r.files.map(safe).join("، ")}` : "این خبر فایل پیوست ندارد."}</p><small>در نسخه نمونه، فایل‌ها در سرور ذخیره نمی‌شوند.</small></div>${r.feedback ? `<h3 class="subheading">بازخورد مدیر</h3><div class="info-card">${safe(r.feedback)}</div>` : ""}</div></section><div><section class="panel"><div class="panel-header"><h3>${I(admin ? "shield" : "clock")} ${admin ? "تصمیم مدیر" : "وضعیت بررسی"}</h3></div><div class="panel-body"><p class="note">${admin ? "خبر را بررسی کنید. انتخاب هر تصمیم وضعیت آن را تغییر می‌دهد." : "این بخش نتیجه آخرین بررسی خبر شما را نشان می‌دهد."}</p>${admin ? `<label class="field"><label>توضیح برای نویسنده</label><textarea class="control textarea" id="admin-feedback" placeholder="علت رد شدن یا مواردی که باید اصلاح شوند...">${safe(r.feedback || "")}</textarea></label><div class="review-stack" style="margin-top:17px"><button class="button success" data-decision="approved">${I("check")} تأیید و انتشار خبر</button><button class="button secondary" data-decision="changes_requested">${I("edit")} بازگشت برای اصلاح</button><button class="button danger" data-decision="rejected">${I("cross")} رد درخواست</button>${r.status === "approved" ? `<button class="button danger" data-decision="removed">${I("trash")} حذف از نمایش عمومی</button>` : ""}</div>` : my && r.status === "changes_requested" ? `<button class="button primary" id="edit-report">${I("edit")} ویرایش و ارسال مجدد</button>` : `<div class="info-card">وضعیت فعلی: ${status(r.status)}<br/>${r.status === "approved" ? "این خبر در صفحه عمومی قابل مشاهده است." : r.status === "pending" ? "خبر شما در صف بررسی مدیر قرار دارد." : r.status === "rejected" ? "این خبر منتشر نمی‌شود." : "از قسمت آثار من می‌توانید وضعیت را پیگیری کنید."}</div>`}</div></section></div></div>`;
    }
    function programsPage() {
        return `
        ${header(
            "بخش‌های خبری",
            "برای ارسال خبر یکی از این برنامه‌ها را انتخاب کنید.",
        )}

        <div class="program-cards">

            ${programs
                .map(
                    (p) => `

                <div class="program-card">

                    <div class="program-symbol">
                        ${I("news")}
                    </div>

                    <div>
                        <h3>${safe(p.name)}</h3>
                        <p>${safe(p.description ?? p.desc ?? "")}</p>
                    </div>

                    <button class="link-btn" data-go="submit">
                        ارسال خبر در این بخش ←
                    </button>

                </div>

            `,
                )
                .join("")}

        </div>
    `;
    }
    function publicPage() {
        const list = publicNews.filter(
            (r) =>
                publicFilter === "all" ||
                Number(r.program_id) === Number(publicFilter),
        );

        return `
        ${header(
            "اخبار منتشرشده",
            "خبرهای تأییدشده، قابل مشاهده برای تمام بازدیدکنندگان.",
        )}

        <div class="filters">

            ${[
                ["all", "همه خبرها"],
                ...programs.map((p) => [String(p.id), p.name]),
            ]
                .map(
                    ([k, l]) => `

                <button
                    class="filter ${publicFilter === k ? "active" : ""}"
                    data-publicfilter="${k}"
                >
                    ${safe(l)}
                </button>

            `,
                )
                .join("")}

        </div>

        <div class="public-cards">

            ${
                list
                    .map(
                        (r) => `

                <article class="news-card">

                    <div class="photo">
                        ${I("news")}
                    </div>

                    <div class="copy">

                        <span class="cat">
                            ${safe(pName(r.program_id))}
                        </span>

                        <h3>${safe(r.title)}</h3>

                        <p>${safe(r.summary)}</p>
                        <button
    type="button"
    class="button secondary"
    data-public-review="${safe(r.id)}"
>
    مشاهده خبر
</button>

                        <div class="foot">
                            <span>${safe(r.author ?? r.user?.name ?? "")}</span>
                            <span>${safe(r.published_at ?? "")}</span>
                        </div>

                    </div>

                </article>

            `,
                    )
                    .join("") || empty("هنوز خبری منتشر نشده است.")
            }

        </div>
    `;
    }
    function usersPage() {
        return `${header("مدیریت کاربران", "مدیران از میان کاربران موجود انتخاب می‌شوند.")}<section class="panel"><div class="panel-header"><h3>${I("users")} حساب‌های کاربری</h3></div><div class="panel-body"><div class="info-card" style="margin-bottom:17px">
        <strong>مدل پیشنهادی:</strong>
         همه افراد در جدول USERS هستند. مقدار فیلد <code>role</code> تعیین می‌کند حساب «کاربر» است یا «مدیر». این تغییر فقط باید توسط مدیر مجاز انجام شود.</div><div class="table-wrap"><table class="data-table"><thead><tr><th>شناسه</th>
         <th>نام</th><th>نام کاربری</th>
         <th>ایمیل</th><th>نقش</th>
         <th>عملیات</th>
         </tr>
         </thead>
         <tbody>
         ${users
             .map(
                 (u) => `<tr><td>#${u.id}</td><td class="title-cell">
        ${safe(u.name)}</td><td dir="ltr" style="text-align:right">
        ${safe(u.username)}</td><td dir="ltr" style="text-align:right">
        ${safe(u.email)}</td><td>${u.role === "admin" ? '<span class="status approved">مدیر</span>' : '<span class="status pending">کاربر</span>'}</td><td>${
            u.id === 1
                ? '<span class="muted">مدیر اصلی</span>'
                : `<button class="button small secondary" data-promote="${u.id}">
        ${u.role === "admin" ? "تبدیل به کاربر" : "انتخاب به عنوان مدیر"}</button>`
        }</td></tr>`,
             )
             .join("")}</tbody></table>
        </div>
        </div>
        </section>`;
    }
    function authPage() {
        const reg = page === "register";
        document.getElementById("app").classList.remove("active");
        document.getElementById("auth").classList.remove("hidden");
        document.getElementById("auth").innerHTML =
            `<section class="auth-visual"><div class="brand-big"><span class="brand-mark">${I("news")}</span><div><h2>خبررسان</h2><small style="color:#9bbabb">سامانه مردمی ارسال و انتشار خبر</small></div></div><h1>هر خبر، <span>یک صدا</span><br/>برای دیده‌شدن شهر شماست.</h1>
          <p>خبرهای خود را در بخش‌های مختلف ثبت کنید، وضعیت بررسی را دنبال کنید و در ساخت یک رسانه مردمی سهیم باشید.</p><div class="auth-dashes"><span></span><span></span><span></span></div>
          <div style="position:absolute;bottom:35px;color:#669193;font-size:11px">نمونه تعاملی آموزشی — طراحی مطابق مرجع ارسالی</div></section><section class="auth-form-area"><div class="auth-form"><div class="eyebrow">
          ${reg ? "ایجاد حساب جدید" : "ورود به سامانه"}</div><h1>${reg ? "به جمع خبرنگاران بپیوندید" : "خوش آمدید 👋"}</h1><p class="lead">
          ${reg ? "برای ارسال خبر یک حساب کاربری ایجاد کنید." : "برای ورود به داشبورد، اطلاعات حساب خود را وارد کنید."}</p><form id="${reg ? "register-form" : "login-form"}">
          ${reg ? `<div class="field"><label>نام و نام خانوادگی</label><input name="name" class="control" required placeholder="نام کامل"/></div><div class="field"><label>نام کاربری</label><input name="username" class="control" required placeholder="نام کاربری یکتا"/></div>` : ""}<div class="field"><label>
          ${reg ? "ایمیل" : "ایمیل یا نام کاربری"}</label><input name="email" class="control" required placeholder="${reg ? "you@example.com" : "user@demo.test"}" dir="ltr" style="text-align:right"/></div><div class="field"><label>رمز عبور</label><input type="password" name="password" class="control" required minlength="4" placeholder="••••••••" dir="ltr" style="text-align:right"/></div>
          <button class="button primary" type="submit">
          ${I(reg ? "users" : "lock")}
          ${reg ? "ساخت حساب کاربری" : "ورود به داشبورد"}</button></form><div class="auth-links" style="margin-top:22px"><span>
          ${reg ? "قبلاً ثبت‌نام کرده‌اید؟" : "حساب کاربری ندارید؟"}</span><button data-go="${reg ? "login" : "register"}">
          ${reg ? "ورود" : "ثبت‌نام"}</button></div><button class="button secondary" style="margin-top:12px" type="button" data-go="public">${I("globe")} مشاهده اخبار بدون ورود</button><div class="demo-account"><div class="caption">ورود سریع برای امتحان نمونه — بدون نیاز به سرور</div>
          <!-- <div class="demo-row">
           <button data-demo="user">
           ${I("users")}<strong>دموی کاربر</strong>
           </button>
           <button data-demo="admin">${I("shield")}
           <strong>دموی مدیر</strong>
           </button>
           </div>-->
           </div>
           <div class="footnote">این فقط یک پروتوتایپ فرانت‌اند است و احراز هویت واقعی ندارد.</div>
           </div>
           </section>`;
    }
    function render() {
        if (
            page === "login" ||
            page === "register" ||
            (!session && page !== "public" && page !== "review")
        ) {
            authPage();
            return;
        }
        document.getElementById("auth").classList.add("hidden");
        document.getElementById("app").classList.add("active");
        renderSidebar();
        const view = (
            {
                dashboard: userDashboard,
                admin: adminDashboard,
                submit: submitPage,
                reports: reportsPage,
                review: reviewPage,
                programs: programsPage,
                public: publicPage,
                users: usersPage,
            }[page] || userDashboard
        )();
        document.getElementById("main").innerHTML = view;
    }
    function modal(title, desc, buttons) {
        document.getElementById("overlay").innerHTML =
            `<div class="modal-backdrop"><div class="modal"><h3>${title}</h3><p>${desc}</p><div class="form-actions">${buttons}</div></div></div>`;
    }
    function closeModal() {
        document.getElementById("overlay").innerHTML = "";
    }
    async function recordDecision(choice) {
    const report = reports.find(
        (item) => Number(item.id) === Number(reviewingId)
    );

    if (!report) {
        toast("Report not found.");
        return;
    }

    // Your current Laravel controller supports only these two statuses.
    if (!["approved", "rejected"].includes(choice)) {
        toast("This review action is not supported by the server yet.");
        return;
    }

    try {
        await apiRequest(`admin/reports/${report.id}/review`, {
            method: "PATCH",
            body: {
                status: choice
            }
        });
    } catch (error) {
        toast("Could not save the decision: " + error.message);
        return;
    }

    // The decision was saved. Reload the report list from Laravel.
    try {
        await refreshReportList();
        go("admin");
        toast("Decision saved successfully.");
    } catch (error) {
        toast("Decision saved, but the report list could not be refreshed: " + error.message);
    }
}
    document.addEventListener("click", async (e) => {
        const btn = e.target.closest(
            "[data-go],[data-demo],[data-public-review],[data-review],[data-filter],[data-publicfilter],[data-decision],[data-promote],#logout,#edit-report,#show-notifications,#confirm-action,#close-modal",
        );
        if (!btn) return;
        if (btn.dataset.publicReview) {
    reviewingId = Number(btn.dataset.publicReview);
    reviewingPublic = true;
    go("review");
    return;
}
        if (btn.dataset.go) {
            if (btn.dataset.go === "submit") editingId = null;
            go(btn.dataset.go);
            return;
        }
        if (btn.dataset.demo) {
            setSession(btn.dataset.demo);
            return;
        }
        if (btn.dataset.review) {
    reviewingId = Number(btn.dataset.review);
    reviewingPublic = false;
    go("review");
    return;
}
        if (btn.dataset.filter) {
            reportFilter = btn.dataset.filter;
            render();
            return;
        }
        if (btn.dataset.publicfilter) {
            publicFilter = btn.dataset.publicfilter;
            setPreferenceCookie("khabarrasan_public_filter", publicFilter);
            render();
            return;
        }
        if (btn.dataset.decision) {
            recordDecision(btn.dataset.decision);
            return;
        }
        if (btn.dataset.promote) {
            const u = users.find((x) => x.id === Number(btn.dataset.promote));
            if (!u || u.id === 1) return;
            const next = u.role === "admin" ? "user" : "admin";
            modal(
                "تغییر نقش کاربر",
                `آیا می‌خواهید نقش «${safe(u.name)}» را به «${next === "admin" ? "مدیر" : "کاربر"}» تغییر دهید؟`,
                `<button class="button secondary" id="close-modal">انصراف</button><button class="button primary" id="confirm-action" data-id="${u.id}" data-role="${next}">تأیید تغییر نقش</button>`,
            );
            return;
        }
        if (btn.id === "confirm-action") {
            const u = users.find((x) => x.id === Number(btn.dataset.id));
            if (u) {
                u.role = btn.dataset.role;
                persist();
            }
            closeModal();
            render();
            toast("نقش کاربر با موفقیت تغییر کرد.");
            return;
        }
        if (btn.id === "close-modal") {
            closeModal();
            return;
        }
        if (btn.id === "logout") {
            btn.disabled = true;
            let logoutError = null;
            try {
                await apiRequest("logout", { method: "POST" });
            } catch (error) {
                logoutError = error;
            }
            authToken = null;
            session = null;
            reports = [];
            users = [];
            persist();
            go("login");
            if (logoutError) toast("Local logout complete, but server logout failed: " + logoutError.message);
            return;
        }
        if (btn.id === "edit-report") {
            editingId = reviewingId;
            go("submit");
            return;
        }
        if (btn.id === "show-notifications") {
            toast("در این نمونه، اعلان‌ها نمایشی هستند.");
            return;
        }
    });
    document.addEventListener("change", (e) => {
        if (e.target.id === "media-input") {
            uploadFiles = Array.from(e.target.files || []).map((f) => f.name);
            document.getElementById("file-names").textContent =
                uploadFiles.join("، ") || "فایلی انتخاب نشده است.";
        }
    });
    document.addEventListener("submit", async (e) => {
        if (e.target.id === "login-form") {
            e.preventDefault();

            const data = new FormData(e.target);

            try {
                const result = await apiRequest("login", {
                    method: "POST",
                    body: {
                        email: data.get("email"),
                        password: data.get("password"),
                    },
                });
                authToken = typeof result.token === "string" ? result.token : null;
                try {
                    session = await apiRequest("me");
                } catch (error) {
                    authToken = null;
                    persist();
                    throw error;
                }
                persist();
                try {
    await refreshReportList();
} catch (error) {
    console.error("Could not load reports:", error);
    toast("Could not load reports: " + error.message);
}

                if (session.role === "admin") {
                    await loadUsers();
                }

                page = session.role === "admin" ? "admin" : "dashboard";
                render();

                toast("ورود موفقیت‌آمیز بود");
            } catch (error) {
                toast(error.message);
            }
        }
        if (e.target.id === "register-form") {
            e.preventDefault();

            const data = new FormData(e.target);

            try {
                const result = await apiRequest("register", {
                    method: "POST",

                    body: {
                        name: data.get("name"),
                        username: data.get("username"),
                        email: data.get("email"),
                        password: data.get("password"),
                    },
                });

                toast("Registration successful!");

                go("login");
            } catch (error) {
                toast(error.message);
            }

            return;
        }
        if (e.target.id === "submit-form") {
            e.preventDefault();
            const data = new FormData(e.target),
                title = String(data.get("title") || "").trim(),
                summary = String(data.get("summary") || "").trim(),
                program_id = Number(data.get("program_id"));
            if (title.length < 4 || summary.length < 20 || !program_id) {
                toast("عنوان و متن کامل خبر را وارد کنید.");
                return;
            }
            if (editingId) {
                const r = reports.find(
                    (x) => x.id === editingId && x.user_id === session.id,
                );
                if (!r || r.status !== "changes_requested") {
                    toast("این خبر در وضعیت قابل ویرایش نیست.");
                    return;
                }
                Object.assign(r, {
                    title,
                    summary,
                    program_id,
                    status: "pending",
                    feedback: "",
                    files: [...new Set([...r.files, ...uploadFiles])],
                    published_at: null,
                });
                editingId = null;
            } else {
                // Send the new report to Laravel.
                try {
                    await apiRequest("reports", {
                        method: "POST",
                        body: {
                            title: title,
                            summary: summary,
                            program_id: program_id,
                        },
                    });
                } catch (error) {
                    toast("Could not save report: " + error.message);
                    return;
                }

                // The report was saved. Now refresh the displayed report list.
                try {
                    const endpoint =
                        session.role === "admin"
                            ? "admin/reports"
                            : "my-reports";

                    const result = await apiRequest(endpoint);
                    const list = Array.isArray(result) ? result : result.data;

                    if (!Array.isArray(list)) {
                        throw new Error(
                            "The API did not return a reports array.",
                        );
                    }

                    reports = list;
                    uploadFiles = [];
                    go("reports");
                    toast("Report saved successfully.");
                } catch (error) {
                    // The POST succeeded, so do not submit the same report again.
                    toast(
                        "Report saved, but the list could not be refreshed: " +
                            error.message,
                    );
                }

                return;
            }
            uploadFiles = [];
            persist();
            go("reports");
            toast("خبر با موفقیت در صف بررسی قرار گرفت.");
            return;
        }
    });
    async function restoreSession() {
        try {
            // Validate the token or server session instead of trusting a cached role.
            session = await apiRequest("me");
            page = session.role === "admin" ? "admin" : "dashboard";
            try {
                await refreshReportList();
                if (session.role === "admin") await loadUsers();
            } catch (error) {
                console.error("Could not load account data:", error);
                toast("Could not load account data: " + error.message);
            }
        } catch (error) {
            session = null;
            if (error.status === 401 || error.status === 403) {
                authToken = null;
                persist();
            } else {
                console.error("Could not restore the session:", error);
            }
        }
        render();
    }
    loadPublicData();
    restoreSession();
})();
