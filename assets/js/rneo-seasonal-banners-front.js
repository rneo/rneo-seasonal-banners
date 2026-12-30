function rneowp_banner_show(site) {
    const cookies = {};
    document.cookie.split("; ").forEach(item => { cookies[item.split("=")[0]] = item.split("=")[1]; });
    const open = site.banners.filter(item => {
        if (item.end > 0 && Date.now() >= item.end * 1000) return false;
        if (item.preview) return true;
        return cookies["rneowp_banner_closed_" + item.id] !== item.hash && !(item.legacy && item.legacy === item.hash && cookies.rneowp_xmasbaner_closed === item.legacy);
    });
    const phone = window.matchMedia("(max-width:767.98px)").matches;
    const config = open.find(item => phone ? item.mobile : item.desktop) || open[0];
    if (!config) return;
    const cookie = "rneowp_banner_closed_" + config.id;
    const style = document.createElement("style");
    style.id = "rneowp_banner-style";
    style.textContent = site.css + "\n" + config.css;
    document.head.appendChild(style);
    const side = config.bottom ? "marginBottom" : "marginTop";
    let banner = null;
    let closed = false;
    let last = "";
    function setSticky(value) {
        if (!site.sticky) return;
        try {
            document.querySelectorAll(site.sticky).forEach(item => { item.style.top = value; });
        } catch (e) {}
    }
    let counted = false;
    function count(type) {
        if (!site.stats || !navigator.sendBeacon) return;
        try {
            navigator.sendBeacon(site.stats, new URLSearchParams({action: "rneowp_banner_stat", nonce: site.nonce, type: type, banner: config.id}));
        } catch (e) {}
    }
    function recalc() {
        if (closed || !banner) return;
        const height = banner.getBoundingClientRect().height;
        const value = height ? height + "px" : "";
        banner.classList.toggle("rneowp-visible", height > 0);
        if (height && !counted) {
            counted = true;
            count("view");
        }
        if (value !== last) {
            document.body.style[side] = value;
            last = value;
        }
        if (!config.bottom) setSticky(height ? (height + banner.offsetTop) + "px" : "");
    }
    function hide() {
        closed = true;
        const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        document.body.classList.add("rneowp-closing-body");
        banner.classList.add("rneowp-closing");
        banner.classList.remove("rneowp-visible");
        document.body.style[side] = "";
        if (!config.bottom) setSticky("");
        setTimeout(() => {
            banner.remove();
            document.body.classList.remove("rneowp-closing-body");
        }, reduced ? 0 : 400);
    }
    function close() {
        if (closed) return;
        count("close");
        hide();
        if (!config.preview) {
            const date = new Date();
            date.setTime(date.getTime() + config.days * 24 * 60 * 60 * 1000);
            document.cookie = cookie + "=" + config.hash + (config.days > 0 ? ";expires=" + date.toUTCString() : "") + ";path=/";
        }
    }
    function countdown() {
        const box = banner.querySelector(".rneowp_banner-countdown");
        if (!box) return;
        let timer = 0;
        function tick() {
            if (closed) {
                clearInterval(timer);
                return;
            }
            const left = Math.ceil(box.dataset.end - Date.now() / 1000);
            if (left <= 0) {
                clearInterval(timer);
                box.remove();
                if (config.end) hide();
                return;
            }
            const parts = [[Math.floor(left / 86400), "d"], [Math.floor(left / 3600) % 24, "h"], [Math.floor(left / 60) % 60, "min"], [left % 60, "s"]];
            box.innerHTML = parts.filter((part, i) => i || part[0]).map(part => "<span>" + part[0] + " <small>" + part[1] + "</small></span>").join("");
        }
        timer = setInterval(tick, 1000);
        tick();
    }
    function insert() {
        if (banner || !document.body) return;
        document.body.insertAdjacentHTML("afterbegin", config.html);
        banner = document.getElementById("rneowp_banner");
        document.getElementById("close-rneowp_banner").addEventListener("click", close);
        banner.addEventListener("click", e => {
            if (e.target.closest(".rneowp_banner-button")) count("click");
        });
        countdown();
        if (config.slide) {
            banner.classList.add("rneowp-closing");
            banner.getBoundingClientRect();
            document.body.classList.add("rneowp-closing-body");
            banner.classList.remove("rneowp-closing");
            setTimeout(() => {
                if (!closed) document.body.classList.remove("rneowp-closing-body");
            }, 400);
        }
        recalc();
        if (window.ResizeObserver) new ResizeObserver(recalc).observe(banner);
        window.addEventListener("resize", recalc);
        document.addEventListener("DOMContentLoaded", recalc);
        window.addEventListener("load", recalc);
    }
    if (config.slide) {
        const start = () => setTimeout(insert, 100);
        if (document.readyState === "complete") start();
        else window.addEventListener("load", start);
        return;
    }
    if (document.body) {
        insert();
        return;
    }
    const observer = new MutationObserver(() => {
        if (!document.body) return;
        observer.disconnect();
        insert();
    });
    observer.observe(document.documentElement, {childList: true});
    document.addEventListener("DOMContentLoaded", insert);
}