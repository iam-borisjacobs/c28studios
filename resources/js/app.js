import "./bootstrap";
import Alpine from "alpinejs";

// Strictly isolated to public Blade layouts (never loaded on /admin/*)
if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}

// C28 Public Engineering Control Plane UI Controllers
window.c28SwitchConsoleTab = function (tabKey) {
    const state = window.__C28_STATE__ || {};
    const tabs = state.consoleTabs || {};
    const tab = tabs[tabKey];
    if (!tab) return;

    document.querySelectorAll(".console-tab-btn").forEach((btn) => {
        if (btn.dataset.tab === tabKey) {
            btn.className =
                "console-tab-btn w-full text-left px-3 py-2.5 rounded-lg text-xs font-medium flex items-center justify-between bg-emerald-500/15 text-neon-400 border border-emerald-500/30";
        } else {
            btn.className =
                "console-tab-btn w-full text-left px-3 py-2.5 rounded-lg text-xs font-medium flex items-center justify-between text-slate-400 hover:text-white hover:bg-white/5 border border-transparent";
        }
    });

    const logContainer = document.getElementById("consoleTerminalLogs");
    if (logContainer && Array.isArray(tab.logs)) {
        logContainer.innerHTML = "";
        tab.logs.forEach((line) => {
            const row = document.createElement("div");
            row.className = "text-slate-300";
            row.textContent = line;
            logContainer.appendChild(row);
        });
    }

    const outcomeEl = document.getElementById("consoleOutcomeDescription");
    if (outcomeEl && tab.outcome) {
        outcomeEl.textContent = tab.outcome;
    }
};

window.c28TriggerConsoleDeploy = function () {
    const badge = document.getElementById("consoleStatusBadge");
    if (!badge) return;
    badge.textContent = "RUNNING CI/CD & TRIVY SECURITY SCAN...";
    setTimeout(() => {
        badge.textContent = "DEPLOYED SHA-88C1F • 0 DOWNTIME";
    }, 800);
};

window.c28SelectArtifact = function (index) {
    const state = window.__C28_STATE__ || {};
    const artifacts = state.codeArtifacts || [];
    const item = artifacts[index];
    if (!item) return;

    const titleEl = document.getElementById("codeFileTitle");
    const codeEl = document.getElementById("codeBlockContent");
    const copyBtn = document.getElementById("codeCopyBtn");
    if (titleEl) titleEl.textContent = item.title || "artifact";
    if (codeEl) codeEl.textContent = item.code || "";
    if (copyBtn) copyBtn.setAttribute("data-code", item.code || "");

    document.querySelectorAll(".snippet-btn").forEach((btn, idx) => {
        btn.className =
            idx === index
                ? "snippet-btn whitespace-nowrap shrink-0 text-[11px] font-mono px-2.5 sm:px-3 py-1.5 rounded-lg transition bg-emerald-500/20 text-neon-400 border border-emerald-500/30 font-semibold"
                : "snippet-btn whitespace-nowrap shrink-0 text-[11px] font-mono px-2.5 sm:px-3 py-1.5 rounded-lg transition text-slate-400 hover:text-white border border-transparent";
    });
};

window.c28SelectBlueprintStep = function (index) {
    const state = window.__C28_STATE__ || {};
    const steps = state.blueprintSteps || [];
    const s = steps[index];
    if (!s) return;

    document.querySelectorAll(".blueprint-node-btn").forEach((btn, idx) => {
        btn.className =
            idx === index
                ? "blueprint-node-btn px-4 py-3.5 rounded-xl text-left font-mono text-xs transition-all border btn-emerald text-obsidian-950 font-bold border-neon-400 shadow-lg"
                : "blueprint-node-btn px-4 py-3.5 rounded-xl text-left font-mono text-xs transition-all border bg-obsidian-950/85 text-slate-300 border-emerald-500/20 hover:border-neon-400/50 hover:text-white";
    });

    const numEl = document.getElementById("bpStepNumber");
    const titleEl = document.getElementById("bpStepTitle");
    const delivEl = document.getElementById("bpStepDeliverable");
    const probEl = document.getElementById("bpStepProblem");
    const outEl = document.getElementById("bpStepOutcome");
    const cmdEl = document.getElementById("bpStepCommand");

    if (numEl)
        numEl.textContent = `STEP ${s.step || "01"} OF ${steps.length} • ${s.category || "ENGINEERING"}`;
    if (titleEl) titleEl.textContent = s.title || "";
    if (delivEl) delivEl.textContent = s.deliverable || "";
    if (probEl) probEl.textContent = s.problem || "";
    if (outEl) outEl.textContent = `✓ ${s.outcome || ""}`;
    if (cmdEl) cmdEl.textContent = s.cmd || "";
};

window.c28SetPricingMode = function (mode) {
    const sprintGrid = document.getElementById("pricingGridSprint");
    const retainerGrid = document.getElementById("pricingGridRetainer");
    const btnSprint = document.getElementById("btnModeSprint");
    const btnRetainer = document.getElementById("btnModeRetainer");

    if (mode === "retainer") {
        if (sprintGrid) sprintGrid.classList.add("hidden");
        if (retainerGrid) retainerGrid.classList.remove("hidden");
        if (btnRetainer)
            btnRetainer.className =
                "px-5 py-2 rounded-full text-xs font-bold transition-all btn-emerald text-obsidian-950";
        if (btnSprint)
            btnSprint.className =
                "px-5 py-2 rounded-full text-xs font-semibold text-slate-400 hover:text-white transition-all";
    } else {
        if (sprintGrid) sprintGrid.classList.remove("hidden");
        if (retainerGrid) retainerGrid.classList.add("hidden");
        if (btnSprint)
            btnSprint.className =
                "px-5 py-2 rounded-full text-xs font-bold transition-all btn-emerald text-obsidian-950";
        if (btnRetainer)
            btnRetainer.className =
                "px-5 py-2 rounded-full text-xs font-semibold text-slate-400 hover:text-white transition-all";
    }
};

window.c28ToggleFaq = function (index) {
    document.querySelectorAll("[data-faq-body]").forEach((body) => {
        const idx = Number(body.getAttribute("data-faq-body"));
        const icon = document.querySelector(`[data-faq-icon="${idx}"]`);
        if (idx === index) {
            const isHidden = body.classList.contains("hidden");
            body.classList.toggle("hidden");
            if (icon) icon.textContent = isHidden ? "−" : "+";
        } else {
            body.classList.add("hidden");
            if (icon) icon.textContent = "+";
        }
    });
};

window.c28CopyCode = function (btn) {
    const code = btn.getAttribute("data-code") || "";
    if (navigator.clipboard && code) {
        navigator.clipboard.writeText(code);
    }
    const prev = btn.textContent;
    btn.textContent = "Copied ✓";
    setTimeout(() => {
        btn.textContent = prev;
    }, 1200);
};

window.c28OpenModal = function (contextLabel, engagementMode = "sprint_fixed") {
    const modal = document.getElementById("consultationModal");
    const badge = document.getElementById("modalBadge");
    const form = document.getElementById("modalForm");
    const success = document.getElementById("modalSuccess");
    const errors = document.getElementById("modalErrors");
    const serviceSelect = document.getElementById("modalServiceSelect");
    const modeSelect = document.getElementById("modalEngagementMode");

    if (!modal) return;

    if (badge && contextLabel) {
        badge.textContent = `C28 • ${String(contextLabel).toUpperCase()}`;
    }
    if (serviceSelect && contextLabel) {
        const normalized = String(contextLabel).toLowerCase();
        if (normalized.includes("mentorship") || normalized.includes("training")) {
            serviceSelect.value = "Mentorship Programme";
        } else if (
            normalized.includes("devsecops") ||
            normalized.includes("security")
        ) {
            serviceSelect.value = "DevSecOps Integration";
        } else if (
            normalized.includes("software") ||
            normalized.includes("saas")
        ) {
            serviceSelect.value = "Software Development";
        } else if (
            normalized.includes("website") ||
            normalized.includes("web")
        ) {
            serviceSelect.value = "Website Development";
        } else {
            serviceSelect.value = "DevOps & Cloud Engineering";
        }
    }
    if (modeSelect && engagementMode) {
        modeSelect.value = engagementMode;
    }
    if (window.c28SyncCustomSelects) {
        window.c28SyncCustomSelects();
    }
    if (errors) {
        errors.classList.add("hidden");
        errors.innerHTML = "";
    }
    if (form) form.classList.remove("hidden");
    if (success) success.classList.add("hidden");
    modal.classList.remove("hidden");
    modal.classList.add("flex");
};

window.c28CloseModal = function () {
    const modal = document.getElementById("consultationModal");
    if (!modal) return;
    if (window.c28CloseAllDropdowns) {
        window.c28CloseAllDropdowns();
    }
    modal.classList.add("hidden");
    modal.classList.remove("flex");
};

window.c28SubmitModal = async function (event) {
    event.preventDefault();
    const form = document.getElementById("modalForm");
    const success = document.getElementById("modalSuccess");
    const errorsBox = document.getElementById("modalErrors");
    const submitBtn = document.getElementById("modalSubmitBtn");
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');

    if (!form) return;

    if (errorsBox) {
        errorsBox.classList.add("hidden");
        errorsBox.innerHTML = "";
    }

    const payload = {
        name: document.getElementById("modalNameInput")?.value || "",
        email: document.getElementById("modalEmailInput")?.value || "",
        company: document.getElementById("modalCompanyInput")?.value || "",
        engagement_mode:
            document.getElementById("modalEngagementMode")?.value ||
            "architecture_review",
        service_interest:
            document.getElementById("modalServiceSelect")?.value ||
            "DevOps & Cloud Engineering",
        repo_url: document.getElementById("modalRepoUrlInput")?.value || "",
        current_infrastructure:
            document.getElementById("modalInfraInput")?.value || "",
        message: document.getElementById("modalNotes")?.value || "",
        website_url:
            document.getElementById("modalWebsiteUrlInput")?.value || "",
    };

    const originalLabel = submitBtn
        ? submitBtn.textContent
        : "Send Engineering Request";
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "Logging Inquiry...";
    }

    try {
        const response = await fetch(
            form.getAttribute("action") || "/inquiries",
            {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfMeta
                        ? csrfMeta.getAttribute("content")
                        : "",
                },
                body: JSON.stringify(payload),
            },
        );

        const data = await response.json().catch(() => ({}));

        if (response.ok) {
            form.reset();
            if (window.c28SyncCustomSelects) {
                window.c28SyncCustomSelects();
            }
            form.classList.add("hidden");
            if (success) success.classList.remove("hidden");
        } else if (errorsBox) {
            const messages = [];
            if (data.errors && typeof data.errors === "object") {
                Object.values(data.errors).forEach((arr) => {
                    if (Array.isArray(arr)) messages.push(...arr);
                });
            } else if (data.message) {
                messages.push(data.message);
            } else {
                messages.push(
                    "Unable to submit inquiry. Please check your inputs and try again.",
                );
            }
            errorsBox.textContent = "";
            messages.forEach((m) => {
                const row = document.createElement("div");
                row.textContent = `• ${String(m)}`;
                errorsBox.appendChild(row);
            });
            errorsBox.classList.remove("hidden");
        }
    } catch {
        if (errorsBox) {
            errorsBox.textContent = "";
            const row = document.createElement("div");
            row.textContent =
                "• Network error occurred. Please try again or email contact@c28studios.dev.";
            errorsBox.appendChild(row);
            errorsBox.classList.remove("hidden");
        }
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalLabel;
        }
    }
};

window.c28ToggleMobileNav = function () {
    const nav = document.getElementById("c28MobileNav");
    if (nav) nav.classList.toggle("hidden");
};

// Theme Switcher (System Theme Auto-Detection + Manual Toggle)
window.c28ApplyThemeMode = function (mode, persistOverride = false) {
    const root = document.documentElement;
    const nextMode = mode === "light" ? "light" : "dark";

    if (nextMode === "light") {
        root.classList.add("theme-light");
        root.classList.remove("dark");
    } else {
        root.classList.add("dark");
        root.classList.remove("theme-light");
    }

    if (persistOverride) {
        try {
            sessionStorage.setItem("c28_theme_override", nextMode);
        } catch {}
    }

    window.c28UpdateThemeButton();
    if (window.c28SwitchHeroAnimationTheme) {
        window.c28SwitchHeroAnimationTheme(nextMode);
    }
};

window.c28UpdateThemeButton = function () {
    const labelEl = document.getElementById("c28ThemeToggleLabel");
    if (!labelEl) return;
    const isLight = document.documentElement.classList.contains("theme-light");
    labelEl.textContent = isLight ? "☀ White" : "☾ Dark";
};

window.c28ToggleTheme = function () {
    const root = document.documentElement;
    const isLight = root.classList.contains("theme-light");
    const nextMode = isLight ? "dark" : "light";
    window.c28ApplyThemeMode(nextMode, true);
};

// Bottom-to-Top ("Back to Top") Controller
window.c28ScrollToTop = function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
};

(function initThemeAndBackToTop() {
    window.c28UpdateThemeButton();

    // Listen for live OS / browser system color scheme changes
    if (window.matchMedia) {
        const mediaQuery = window.matchMedia("(prefers-color-scheme: light)");
        const handleSystemThemeChange = (e) => {
            try {
                sessionStorage.removeItem("c28_theme_override");
            } catch {}
            window.c28ApplyThemeMode(e.matches ? "light" : "dark", false);
        };

        if (typeof mediaQuery.addEventListener === "function") {
            mediaQuery.addEventListener("change", handleSystemThemeChange);
        } else if (typeof mediaQuery.addListener === "function") {
            mediaQuery.addListener(handleSystemThemeChange);
        }
    }

    const backToTopBtn = document.getElementById("c28BackToTop");
    if (!backToTopBtn) return;

    const onScroll = () => {
        if (window.scrollY > 320) {
            backToTopBtn.classList.remove("hidden");
            backToTopBtn.classList.add("flex");
        } else {
            backToTopBtn.classList.add("hidden");
            backToTopBtn.classList.remove("flex");
        }
    };

    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
})();

window.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        window.c28CloseModal();
    }
});

// Hero Dual-Theme HTML5 Video Player (Time-Synced Dark <-> Light Crossfade + Motion Guardrails)
(function initHeroCubeVideoPlayer() {
    const stage = document.getElementById("heroCubeStage");
    const videoWrap = document.getElementById("heroCubeVideoWrap");
    const darkVideo = document.getElementById("heroCubeVideoDark");
    const lightVideo = document.getElementById("heroCubeVideoLight");
    const playbackToggle = document.getElementById("heroCubePlaybackToggle");
    const playbackLabel = document.getElementById("heroCubePlaybackLabel");
    const playbackIcon = document.getElementById("heroCubePlaybackIcon");
    const meterBars = Array.from(
        document.querySelectorAll("#heroTelemetryMeter [data-meter-bar]"),
    );

    if (!stage || !darkVideo || !lightVideo) return;

    const videos = { dark: darkVideo, light: lightVideo };
    const DEFAULT_DURATION = 12.0;
    const reducedMotionQuery = window.matchMedia
        ? window.matchMedia("(prefers-reduced-motion: reduce)")
        : null;

    let activeTheme = document.documentElement.classList.contains("theme-light")
        ? "light"
        : "dark";
    let userPaused = Boolean(reducedMotionQuery && reducedMotionQuery.matches);
    let inViewport = true;
    let tabVisible = !document.hidden;
    let switchTimer = null;
    let switchSeq = 0;

    function hydrateVideo(video) {
        if (!video || video.dataset.hydrated === "true") return;
        const lazySources = video.querySelectorAll("source[data-src]");
        if (lazySources.length > 0) {
            lazySources.forEach((source) => {
                source.setAttribute("src", source.getAttribute("data-src"));
                source.removeAttribute("data-src");
            });
            video.setAttribute("preload", "auto");
            video.load();
        }
        video.dataset.hydrated = "true";
    }

    function attachErrorFallback(video) {
        const sources = video.querySelectorAll("source");
        const lastSource = sources[sources.length - 1];
        const handleFallback = () => {
            const jpgPoster = video.getAttribute("data-poster-fallback");
            if (jpgPoster && video.getAttribute("poster") !== jpgPoster) {
                video.setAttribute("poster", jpgPoster);
            }
            video.pause();
        };
        video.addEventListener("error", handleFallback);
        if (lastSource) {
            lastSource.addEventListener("error", handleFallback);
        }
    }

    attachErrorFallback(darkVideo);
    attachErrorFallback(lightVideo);

    function shouldPlay() {
        return !userPaused && inViewport && tabVisible;
    }

    function safePlay(video) {
        if (!video) return;
        video.muted = true;
        const p = video.play();
        if (p && typeof p.catch === "function") {
            p.catch(() => {});
        }
    }

    function updatePlaybackChip() {
        if (!playbackToggle) return;
        playbackToggle.setAttribute("aria-pressed", userPaused ? "true" : "false");
        playbackToggle.setAttribute(
            "aria-label",
            userPaused
                ? "Play background 3D cube animation"
                : "Pause background 3D cube animation",
        );
        if (playbackLabel) {
            playbackLabel.textContent = userPaused ? "PAUSED" : "30 FPS • LIVE";
        }
        if (playbackIcon) {
            playbackIcon.textContent = userPaused ? "▶" : "II";
        }
    }

    function syncActivePlayback() {
        const activeVideo = videos[activeTheme];
        const inactiveVideo = videos[activeTheme === "light" ? "dark" : "light"];
        if (inactiveVideo && !inactiveVideo.paused) {
            inactiveVideo.pause();
        }
        if (shouldPlay()) {
            hydrateVideo(activeVideo);
            safePlay(activeVideo);
        } else if (activeVideo && !activeVideo.paused) {
            activeVideo.pause();
        }
    }

    window.c28SwitchHeroAnimationTheme = function (mode) {
        const nextTheme = mode === "light" ? "light" : "dark";
        const prevTheme = activeTheme;
        activeTheme = nextTheme;
        stage.setAttribute("data-active-theme", nextTheme);

        const incoming = videos[nextTheme];
        const outgoing = videos[nextTheme === "light" ? "dark" : "light"];
        const currentSeq = ++switchSeq;

        if (switchTimer) {
            clearTimeout(switchTimer);
            switchTimer = null;
        }

        incoming.classList.add("is-active");
        incoming.removeAttribute("aria-hidden");
        outgoing.classList.remove("is-active");
        outgoing.setAttribute("aria-hidden", "true");

        if (nextTheme === prevTheme) {
            syncActivePlayback();
            return;
        }

        const outDuration =
            Number.isFinite(outgoing.duration) && outgoing.duration > 0
                ? outgoing.duration
                : DEFAULT_DURATION;
        const syncTime =
            Number.isFinite(outgoing.currentTime) && outgoing.currentTime > 0
                ? outgoing.currentTime % outDuration
                : 0;

        hydrateVideo(incoming);

        const applySyncAndPlay = () => {
            if (currentSeq !== switchSeq) return;
            try {
                const inDuration =
                    Number.isFinite(incoming.duration) && incoming.duration > 0
                        ? incoming.duration
                        : outDuration;
                incoming.currentTime = syncTime % inDuration;
            } catch {}
            if (shouldPlay()) {
                safePlay(incoming);
            } else {
                incoming.pause();
            }
        };

        if (incoming.readyState >= 1) {
            applySyncAndPlay();
        } else {
            incoming.addEventListener("loadedmetadata", applySyncAndPlay, {
                once: true,
            });
            if (shouldPlay()) {
                safePlay(incoming);
            }
        }

        switchTimer = window.setTimeout(() => {
            if (currentSeq === switchSeq) {
                outgoing.pause();
            }
        }, 260);
    };

    // Accessible manual pause / resume toggle
    if (playbackToggle) {
        playbackToggle.addEventListener("click", () => {
            userPaused = !userPaused;
            updatePlaybackChip();
            syncActivePlayback();
        });
    }

    // Pause when scrolled out of viewport to save GPU/battery
    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                const entry = entries[0];
                if (!entry) return;
                inViewport = entry.isIntersecting;
                syncActivePlayback();
            },
            { threshold: 0.1 },
        );
        observer.observe(stage);
    }

    // Pause when tab is hidden
    document.addEventListener("visibilitychange", () => {
        tabVisible = !document.hidden;
        syncActivePlayback();
    });

    // React dynamically to OS prefers-reduced-motion changes
    if (reducedMotionQuery) {
        const onMotionChange = (e) => {
            userPaused = e.matches;
            updatePlaybackChip();
            syncActivePlayback();
        };
        if (typeof reducedMotionQuery.addEventListener === "function") {
            reducedMotionQuery.addEventListener("change", onMotionChange);
        } else if (typeof reducedMotionQuery.addListener === "function") {
            reducedMotionQuery.addListener(onMotionChange);
        }
    }

    // Subtle organic 14-segment telemetry equalizer loop (bars 0-8 solid, oscillating 9-11)
    if (meterBars.length === 14) {
        const meterLevels = [10, 11, 10, 9, 10, 11, 9, 10];
        let meterIdx = 0;
        window.setInterval(() => {
            if (!shouldPlay()) return;
            meterIdx = (meterIdx + 1) % meterLevels.length;
            const activeCount = meterLevels[meterIdx];
            meterBars.forEach((bar, i) => {
                bar.classList.toggle("is-active", i < activeCount);
            });
        }, 1800);
    }

    // Subtle desktop pointer micro-parallax (max +/-6px, fine pointer only)
    const finePointer =
        window.matchMedia &&
        window.matchMedia("(hover: hover) and (pointer: fine)").matches;
    if (videoWrap && finePointer) {
        let targetX = 0;
        let targetY = 0;
        let currentX = 0;
        let currentY = 0;
        let rafId = null;

        const stepParallax = () => {
            currentX += (targetX - currentX) * 0.08;
            currentY += (targetY - currentY) * 0.08;
            if (
                Math.abs(targetX - currentX) < 0.05 &&
                Math.abs(targetY - currentY) < 0.05
            ) {
                currentX = targetX;
                currentY = targetY;
                videoWrap.style.transform =
                    currentX === 0 && currentY === 0
                        ? ""
                        : `translate3d(${currentX.toFixed(2)}px, ${currentY.toFixed(2)}px, 0)`;
                rafId = null;
                return;
            }
            videoWrap.style.transform = `translate3d(${currentX.toFixed(2)}px, ${currentY.toFixed(2)}px, 0)`;
            rafId = window.requestAnimationFrame(stepParallax);
        };

        stage.addEventListener("mousemove", (e) => {
            if (!shouldPlay()) return;
            const rect = stage.getBoundingClientRect();
            const nx = (e.clientX - rect.left) / rect.width - 0.5;
            const ny = (e.clientY - rect.top) / rect.height - 0.5;
            targetX = nx * 12; // +/-6px
            targetY = ny * 12;
            if (!rafId) rafId = window.requestAnimationFrame(stepParallax);
        });

        stage.addEventListener("mouseleave", () => {
            targetX = 0;
            targetY = 0;
            if (!rafId) rafId = window.requestAnimationFrame(stepParallax);
        });
    }

    // Initial mount hydration (downloads ONLY the active theme's single video file)
    stage.setAttribute("data-active-theme", activeTheme);
    const activeVideo = videos[activeTheme];
    const inactiveVideo = videos[activeTheme === "light" ? "dark" : "light"];
    activeVideo.classList.add("is-active");
    activeVideo.removeAttribute("aria-hidden");
    inactiveVideo.classList.remove("is-active");
    inactiveVideo.setAttribute("aria-hidden", "true");
    inactiveVideo.pause();

    if (videoWrap && !(reducedMotionQuery && reducedMotionQuery.matches)) {
        videoWrap.classList.add("is-entering");
        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
                videoWrap.classList.remove("is-entering");
                videoWrap.classList.add("is-entered");
            });
        });
    }

    updatePlaybackChip();
    syncActivePlayback();
})();

// Custom C28 Select Dropdown Enhancer
(function initCustomSelects() {
    const selects = Array.from(document.querySelectorAll("select.c28-select"));
    if (!selects.length) return;

    const instances = [];

    function closeAll(exceptWrapper) {
        instances.forEach((inst) => {
            if (inst.wrapper !== exceptWrapper) {
                inst.wrapper.classList.remove("is-open");
                inst.menu.classList.add("hidden");
                inst.trigger.setAttribute("aria-expanded", "false");
            }
        });
    }

    window.c28CloseAllDropdowns = function () {
        closeAll(null);
    };

    window.c28SyncCustomSelects = function () {
        instances.forEach((inst) => inst.syncFromSelect());
    };

    selects.forEach((select) => {
        if (select.dataset.c28Enhanced === "true") return;
        select.dataset.c28Enhanced = "true";

        const wrapper = document.createElement("div");
        wrapper.className = "c28-dropdown";

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        select.classList.add("sr-only");
        select.setAttribute("tabindex", "-1");

        const trigger = document.createElement("button");
        trigger.type = "button";
        trigger.className = "c28-dropdown-trigger text-xs sm:text-sm";
        trigger.setAttribute("aria-haspopup", "listbox");
        trigger.setAttribute("aria-expanded", "false");

        const labelSpan = document.createElement("span");
        labelSpan.className = "truncate font-medium";

        const chevron = document.createElementNS("http://www.w3.org/2000/svg", "svg");
        chevron.setAttribute("viewBox", "0 0 24 24");
        chevron.setAttribute("fill", "none");
        chevron.setAttribute("stroke", "currentColor");
        chevron.setAttribute("stroke-width", "2.25");
        chevron.setAttribute("class", "c28-dropdown-chevron");
        chevron.innerHTML =
            '<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevron);

        const menu = document.createElement("div");
        menu.className = "c28-dropdown-menu hidden";
        menu.setAttribute("role", "listbox");

        const optionButtons = [];

        Array.from(select.options).forEach((opt) => {
            const itemBtn = document.createElement("button");
            itemBtn.type = "button";
            itemBtn.className = "c28-dropdown-option";
            itemBtn.setAttribute("role", "option");
            itemBtn.dataset.value = opt.value;

            const textWrap = document.createElement("div");
            textWrap.className = "min-w-0 flex-1";

            const titleDiv = document.createElement("div");
            titleDiv.className = "c28-dropdown-option-title";
            titleDiv.textContent = opt.textContent.trim();
            textWrap.appendChild(titleDiv);

            const subtitle = opt.dataset.subtitle;
            if (subtitle) {
                const subDiv = document.createElement("div");
                subDiv.className = "c28-dropdown-option-subtitle";
                subDiv.textContent = subtitle;
                textWrap.appendChild(subDiv);
            }

            const checkSpan = document.createElement("span");
            checkSpan.className = "c28-dropdown-check";
            checkSpan.innerHTML = "&#10003;";

            itemBtn.appendChild(textWrap);
            itemBtn.appendChild(checkSpan);

            itemBtn.addEventListener("click", () => {
                select.value = opt.value;
                select.dispatchEvent(new Event("change", { bubbles: true }));
                syncFromSelect();
                closeAll(null);
                trigger.focus();
            });

            optionButtons.push(itemBtn);
            menu.appendChild(itemBtn);
        });

        function syncFromSelect() {
            const activeOpt =
                select.options[select.selectedIndex] || select.options[0];
            labelSpan.textContent = activeOpt
                ? activeOpt.textContent.trim()
                : "";
            optionButtons.forEach((btn) => {
                const selected = activeOpt && btn.dataset.value === activeOpt.value;
                btn.classList.toggle("is-selected", Boolean(selected));
                btn.setAttribute("aria-selected", selected ? "true" : "false");
            });
        }

        trigger.addEventListener("click", (e) => {
            e.stopPropagation();
            const isOpen = wrapper.classList.contains("is-open");
            closeAll(wrapper);
            if (isOpen) {
                wrapper.classList.remove("is-open");
                menu.classList.add("hidden");
                trigger.setAttribute("aria-expanded", "false");
            } else {
                wrapper.classList.add("is-open");
                menu.classList.remove("hidden");
                trigger.setAttribute("aria-expanded", "true");
            }
        });

        select.addEventListener("change", syncFromSelect);

        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);

        syncFromSelect();
        instances.push({ wrapper, trigger, menu, syncFromSelect });
    });

    document.addEventListener("click", (e) => {
        if (!e.target.closest(".c28-dropdown")) {
            closeAll(null);
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            closeAll(null);
        }
    });
})();

// Mentorship Curriculum Tabs & Direct Enrollment Form Controllers
window.c28SelectMentorshipTrack = function (trackKey, scrollToSection = false) {
    const key = String(trackKey || "starter");
    const tabs = document.querySelectorAll("[data-mentorship-tab]");
    const panels = document.querySelectorAll("[data-mentorship-panel]");
    if (!tabs.length || !panels.length) return;

    tabs.forEach((btn) => {
        const isActive = btn.getAttribute("data-mentorship-tab") === key;
        btn.setAttribute("aria-selected", isActive ? "true" : "false");
        btn.className = isActive
            ? "mentorship-tab-btn px-4 py-2.5 rounded-[2px] text-xs font-mono transition-colors border bg-neon-accent text-obsidian-950 font-bold border-neon-accent"
            : "mentorship-tab-btn px-4 py-2.5 rounded-[2px] text-xs font-mono transition-colors border bg-[#181818] text-slate-300 border-white/15 hover:border-neon-accent/60 hover:text-white";
    });

    panels.forEach((panel) => {
        const panelKey = panel.getAttribute("data-mentorship-panel");
        const shouldShow = key === "all" || panelKey === key;
        panel.classList.toggle("hidden", !shouldShow);
    });

    if (scrollToSection) {
        const section = document.getElementById("curriculum");
        if (section) {
            section.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    }
};

window.c28SelectMentorshipPackage = function (packageValue, budgetValue) {
    const select = document.getElementById("mentorship_package");
    const budgetInput = document.getElementById("mentorship_budget_range");
    const form = document.getElementById("mentorshipForm");
    const success = document.getElementById("mentorshipFormSuccess");

    if (form) form.classList.remove("hidden");
    if (success) success.classList.add("hidden");

    if (select && packageValue) {
        select.value = packageValue;
        select.dispatchEvent(new Event("change", { bubbles: true }));
    }
    if (budgetInput && budgetValue) {
        budgetInput.value = budgetValue;
    }
    if (window.c28SyncCustomSelects) {
        window.c28SyncCustomSelects();
    }

    const target = document.getElementById("apply");
    if (target) {
        target.scrollIntoView({ behavior: "smooth", block: "start" });
    }
    const nameInput = document.getElementById("mentorship_name");
    if (nameInput) {
        window.setTimeout(() => nameInput.focus({ preventScroll: true }), 450);
    }
};

window.c28ResetMentorshipForm = function () {
    const form = document.getElementById("mentorshipForm");
    const success = document.getElementById("mentorshipFormSuccess");
    const errorsBox = document.getElementById("mentorshipFormErrors");
    if (errorsBox) {
        errorsBox.classList.add("hidden");
        errorsBox.textContent = "";
    }
    if (form) form.classList.remove("hidden");
    if (success) success.classList.add("hidden");
};

window.c28SubmitMentorshipForm = async function (event) {
    event.preventDefault();
    const form = document.getElementById("mentorshipForm");
    const success = document.getElementById("mentorshipFormSuccess");
    const errorsBox = document.getElementById("mentorshipFormErrors");
    const submitBtn = document.getElementById("mentorshipSubmitBtn");
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const pkgSelect = document.getElementById("mentorship_package");
    const budgetInput = document.getElementById("mentorship_budget_range");

    if (!form) return;

    if (errorsBox) {
        errorsBox.classList.add("hidden");
        errorsBox.textContent = "";
    }

    const selectedOpt =
        pkgSelect && pkgSelect.selectedIndex >= 0
            ? pkgSelect.options[pkgSelect.selectedIndex]
            : null;
    const budget =
        (selectedOpt && selectedOpt.getAttribute("data-budget")) ||
        (budgetInput && budgetInput.value) ||
        "";

    const payload = {
        name: document.getElementById("mentorship_name")?.value || "",
        email: document.getElementById("mentorship_email")?.value || "",
        company: document.getElementById("mentorship_background")?.value || "",
        service_interest: pkgSelect?.value || "Mentorship — Premium",
        engagement_mode: "sprint_fixed",
        project_type: "Practical Web Development Mentorship",
        budget_range: budget,
        timeline: document.getElementById("mentorship_timeline")?.value || "",
        message: document.getElementById("mentorship_message")?.value || "",
        website_url:
            document.getElementById("mentorship_website_url")?.value || "",
    };

    const originalLabel = submitBtn
        ? submitBtn.textContent
        : "Request Mentorship Enrollment →";
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "Submitting Application...";
    }

    try {
        const response = await fetch(
            form.getAttribute("action") || "/inquiries",
            {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfMeta
                        ? csrfMeta.getAttribute("content")
                        : "",
                },
                body: JSON.stringify(payload),
            },
        );

        const data = await response.json().catch(() => ({}));

        if (response.ok) {
            form.reset();
            if (window.c28SyncCustomSelects) {
                window.c28SyncCustomSelects();
            }
            form.classList.add("hidden");
            if (success) success.classList.remove("hidden");
        } else if (errorsBox) {
            const messages = [];
            if (data.errors && typeof data.errors === "object") {
                Object.values(data.errors).forEach((arr) => {
                    if (Array.isArray(arr)) messages.push(...arr);
                });
            } else if (data.message) {
                messages.push(data.message);
            } else {
                messages.push(
                    "Unable to submit mentorship inquiry. Please check your details and try again.",
                );
            }
            errorsBox.textContent = "";
            messages.forEach((m) => {
                const row = document.createElement("div");
                row.textContent = `• ${String(m)}`;
                errorsBox.appendChild(row);
            });
            errorsBox.classList.remove("hidden");
        }
    } catch {
        if (errorsBox) {
            errorsBox.textContent = "";
            const row = document.createElement("div");
            row.textContent =
                "• Network error occurred. Please try again or reach us directly via email.";
            errorsBox.appendChild(row);
            errorsBox.classList.remove("hidden");
        }
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalLabel;
        }
    }
};

(function initMentorshipBudgetSync() {
    const pkgSelect = document.getElementById("mentorship_package");
    const budgetInput = document.getElementById("mentorship_budget_range");
    if (!pkgSelect || !budgetInput) return;

    const syncBudget = () => {
        const opt = pkgSelect.options[pkgSelect.selectedIndex];
        const b = opt ? opt.getAttribute("data-budget") : "";
        if (b) budgetInput.value = b;
    };
    pkgSelect.addEventListener("change", syncBudget);
    syncBudget();
})();

window.c28ToggleOptionalFields = function (targetId, triggerBtn) {
    const panel = document.getElementById(targetId);
    if (!panel) return;
    const willOpen = panel.classList.contains("hidden");
    panel.classList.toggle("hidden");
    if (triggerBtn) {
        triggerBtn.setAttribute("aria-expanded", willOpen ? "true" : "false");
        const span = triggerBtn.querySelector("span") || triggerBtn;
        if (willOpen) {
            span.textContent = "− Hide optional technical details";
        } else {
            span.textContent =
                targetId === "contactOptionalFields"
                    ? "+ Add technical details (optional — repository, infrastructure, timeline)"
                    : "+ Add technical details (optional)";
        }
    }
    if (willOpen && window.c28SyncCustomSelects) {
        window.c28SyncCustomSelects();
    }
};

// Archive filter pills for /projects and /insights
window.c28FilterProjects = function (workType) {
    document.querySelectorAll("[data-project-filter]").forEach((btn) => {
        const active = btn.getAttribute("data-project-filter") === workType;
        btn.className = active
            ? "px-4 py-2 rounded-full text-xs font-mono font-bold transition btn-emerald text-obsidian-950"
            : "px-4 py-2 rounded-full text-xs font-mono text-slate-300 bg-obsidian-950/90 border border-white/15 hover:border-neon-400/50 transition";
    });
    document.querySelectorAll("[data-project-card]").forEach((card) => {
        const cardType = card.getAttribute("data-work-type");
        card.classList.toggle("hidden", workType !== "all" && cardType !== workType);
    });
};

window.c28FilterPosts = function (category) {
    document.querySelectorAll("[data-post-filter]").forEach((btn) => {
        const active = btn.getAttribute("data-post-filter") === category;
        btn.className = active
            ? "px-3.5 py-1.5 rounded-full text-xs font-mono font-bold transition btn-emerald text-obsidian-950"
            : "px-3.5 py-1.5 rounded-full text-xs font-mono text-slate-300 bg-obsidian-950/90 border border-white/15 hover:border-neon-400/50 transition";
    });
    document.querySelectorAll("[data-post-card]").forEach((card) => {
        const cardCat = card.getAttribute("data-category");
        card.classList.toggle("hidden", category !== "all" && cardCat !== category);
    });
};



