 // Menu mobile + fermeture du sous-menu "Le serveur" quand on clique ailleurs
  const menuBtn = document.querySelector(".menu-btn");
  const navMenu = document.getElementById("nav-menu");
  menuBtn.addEventListener("click", () => {
    const o = navMenu.classList.toggle("ouvert");
    menuBtn.setAttribute("aria-expanded", o);
  });
  document.addEventListener("click", e => {
    document.querySelectorAll(".nav-liens details[open]").forEach(d => { if (!d.contains(e.target)) d.open = false; });
  });

  /* Copier l'IP : le bouton dit ce qu'il a fait, puis redevient lui-même.
     Hors https/localhost, on sélectionne l'adresse pour faire Ctrl+C. */
  (function () {
    const bouton = document.getElementById("copier-ip");
    const ip = document.getElementById("ip-serveur");
    bouton.addEventListener("click", function () {
      const texte = ip.textContent.trim();
      const dire = function (message) {
        const avant = bouton.textContent;
        bouton.textContent = message;
        setTimeout(function () { bouton.textContent = avant; }, 1800);
      };
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(texte)
          .then(function () { dire("Copiée !"); })
          .catch(function () { dire("Copie refusée"); });
        return;
      }
      const selection = window.getSelection();
      const plage = document.createRange();
      plage.selectNodeContents(ip);
      selection.removeAllRanges();
      selection.addRange(plage);
      dire("Fais Ctrl+C");
    });
  })();

  // Guirlande lumineuse sous la barre de navigation
  function guirlande() {
    const svg = document.getElementById("guirlande");
    const w = svg.clientWidth, creux = 150, prof = 16;
    const n = Math.ceil(w / creux);
    const couleurs = ["#E2566F", "#FFD27A", "#4FB286", "#F5B3D3", "#9EC8FF"];
    let d = "M0 2", bulbes = "", k = 0;
    for (let i = 0; i < n; i++) {
      const x0 = i * creux, x1 = x0 + creux;
      d += ` Q${x0 + creux / 2} ${2 + prof * 2} ${x1} 2`;
      for (let j = 1; j <= 4; j++) {
        const t = j / 5, x = x0 + t * creux, y = 2 + 2 * (1 - t) * t * prof * 2;
        const c = couleurs[k++ % couleurs.length];
        bulbes += `<g class="ampoule"><circle cx="${x}" cy="${y + 8}" r="7" fill="${c}" opacity=".25"/><rect x="${x - 3}" y="${y + 2}" width="6" height="11" rx="3" fill="${c}"/></g>`;
      }
    }
    svg.setAttribute("viewBox", `0 0 ${w} 34`);
    svg.innerHTML = `<path class="fil" d="${d}"/>` + bulbes;
  }
  guirlande();

  // Neige qui tombe (à la place des pétales ; quelques flocons roses en clin d'œil)
  const cv = document.getElementById("neige"), ctx = cv.getContext("2d");
  let flocons = [];
  function taille() {
    cv.width = innerWidth * devicePixelRatio; cv.height = innerHeight * devicePixelRatio;
    ctx.setTransform(devicePixelRatio, 0, 0, devicePixelRatio, 0, 0);
    const nb = Math.round(Math.min(110, innerWidth / 13));
    flocons = Array.from({ length: nb }, () => ({
      x: Math.random() * innerWidth, y: Math.random() * innerHeight,
      r: 1 + Math.random() * 2.4, v: .35 + Math.random() * .9,
      a: Math.random() * Math.PI * 2, rose: Math.random() < .12
    }));
  }
  function anim() {
    ctx.clearRect(0, 0, innerWidth, innerHeight);
    for (const f of flocons) {
      f.y += f.v; f.a += .01; f.x += Math.sin(f.a) * .4;
      if (f.y > innerHeight + 5) { f.y = -5; f.x = Math.random() * innerWidth; }
      ctx.beginPath(); ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
      ctx.fillStyle = f.rose ? "rgba(245,179,211,.75)" : "rgba(244,248,255,.8)";
      ctx.fill();
    }
    requestAnimationFrame(anim);
  }
  taille();
  if (!matchMedia("(prefers-reduced-motion: reduce)").matches) anim();
  let tm; addEventListener("resize", () => { clearTimeout(tm); tm = setTimeout(() => { taille(); guirlande(); }, 150); });