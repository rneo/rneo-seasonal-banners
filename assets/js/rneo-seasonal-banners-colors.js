(function() {
    const style = document.getElementById("rneowp_banner_option").style;
    const menu = document.getElementById("adminmenu");
    const current = menu ? menu.querySelector("li.wp-has-current-submenu > a.menu-top") : null;
    const item = menu ? menu.querySelector("li:not(.wp-has-current-submenu) > a.menu-top:not(.wp-has-current-submenu)") : null;
    if (!current || !item) return;
    const set = (name, node, property) => {
        const value = getComputedStyle(node)[property];
        if (value && value !== "transparent" && value !== "rgba(0, 0, 0, 0)") style.setProperty("--rneowp-" + name, value);
    };
    set("base", menu, "backgroundColor");
    set("base-text", item, "color");
    set("accent", current, "backgroundColor");
    set("accent-text", current, "color");
})();