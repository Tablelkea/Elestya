(() => {
    // Session expirée : toute réponse 401 d'une API renvoie vers la page de connexion
    const nativeFetch = window.fetch.bind(window);
    window.fetch = async (...args) => {
        const response = await nativeFetch(...args);
        if (response.status === 401) {
            const next = (location.pathname.split("/").pop() || "index.php") + location.search;
            location.href = "login.php?next=" + encodeURIComponent(next);
        }
        return response;
    };

    const header = document.getElementById("site-header");

    if (!header) return;

    function createElement(tag, className, text) {
        const element = document.createElement(tag);

        if (className) element.className = className;
        if (text) element.textContent = text;

        return element;
    }

    const logo = createElement("a", "logo");
    logo.href = "index.php";

    const logoImage = createElement("img");
    logoImage.src = "https://xn--elstya-cva.fr/assets/themes/elestya/img/logo.png?v1.2.13=";
    logoImage.alt = "";

    const logoText = createElement("span");
    logoText.append("Eléstya ", createElement("small", "", "ADMIN"));
    logo.append(logoImage, logoText);

    const currentPage = location.pathname.split("/").pop() || "index.php";
    const activePage = currentPage === "player.php" ? "players.php" : currentPage;
    const navigation = createElement("nav", "site-nav");
    navigation.setAttribute("aria-label", "Navigation principale");

    const links = [
        ["index.php", "Dashboard"],
        ["projects.php", "Gestion des projets"],
        ["players.php", "Joueurs"]
    ];

    if ((window.PANEL || {}).role === "admin") {
        links.push(["staff.php", "Staff"]);
    }

    for (const [href, label] of links) {
        const link = createElement("a", "site-nav-link", label);
        link.href = href;

        if (activePage === href) {
            link.setAttribute("aria-current", "page");
        }

        navigation.append(link);
    }

    const actions = createElement("div", "header-actions");
    actions.append(createElement("span", "panel-label", "Espace staff"));

    const themeButton = createElement("button", "theme-toggle");
    themeButton.type = "button";
    themeButton.id = "theme-toggle";
    themeButton.setAttribute("role", "switch");
    themeButton.setAttribute("aria-checked", "false");
    themeButton.setAttribute("aria-label", "Activer le mode sombre");
    themeButton.title = "Changer de thème";
    themeButton.append(
        createElement("span", "theme-thumb"),
        createElement("span", "theme-icon", "☼︎"),
        createElement("span", "theme-icon", "☾︎")
    );

    for (const child of themeButton.children) {
        child.setAttribute("aria-hidden", "true");
    }

    actions.append(themeButton);

    const panel = window.PANEL || {};
    if (panel.user) {
        const logoutForm = createElement("form", "logout-form");
        logoutForm.method = "post";
        logoutForm.action = "logout.php";

        const csrf = createElement("input");
        csrf.type = "hidden";
        csrf.name = "csrf";
        csrf.value = panel.csrf || "";

        const logoutButton = createElement("button", "logout-button", "Déconnexion");
        logoutButton.type = "submit";
        logoutButton.title = "Connecté en tant que " + panel.user;

        logoutForm.append(csrf, logoutButton);
        actions.querySelector(".panel-label").textContent = panel.user;
        actions.append(logoutForm);
    }
    header.replaceChildren(logo, navigation, actions);
})();
