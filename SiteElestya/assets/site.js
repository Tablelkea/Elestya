/* Eléstya : scripts communs à toutes les pages */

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
    if (!bouton || !ip) return;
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
    const nb = Math.round(Math.min(170, innerWidth / 8));
    flocons = Array.from({ length: nb }, () => ({
      x: Math.random() * innerWidth, y: Math.random() * innerHeight,
      r: 1 + Math.random() * 2.4, etoile: Math.random() < .1, v: .35 + Math.random() * .9,
      a: Math.random() * Math.PI * 2, rose: Math.random() < .12
    }));
  }
  function anim() {
    ctx.clearRect(0, 0, innerWidth, innerHeight);
    for (const f of flocons) {
      f.y += f.v; f.a += .01; f.x += Math.sin(f.a) * .4;
      // La souris souffle sur les flocons proches
      const dx = f.x - souris.x, dy = f.y - souris.y, dist = Math.hypot(dx, dy);
      if (dist < 90 && dist > 0) { const force = (90 - dist) / 90 * 2.2; f.x += dx / dist * force; f.y += dy / dist * force; }
      if (f.y > innerHeight + 5) { f.y = -5; f.x = Math.random() * innerWidth; }
      if (f.etoile) {
        // Gros flocon à six branches
        const R = f.r * 3.2;
        ctx.save(); ctx.translate(f.x, f.y); ctx.rotate(f.a);
        ctx.strokeStyle = "rgba(244,248,255,.85)"; ctx.lineWidth = 1.2; ctx.beginPath();
        for (let b = 0; b < 6; b++) {
          ctx.rotate(Math.PI / 3);
          ctx.moveTo(0, 0); ctx.lineTo(0, R);
          ctx.moveTo(0, R * .55); ctx.lineTo(R * .25, R * .78);
          ctx.moveTo(0, R * .55); ctx.lineTo(-R * .25, R * .78);
        }
        ctx.stroke(); ctx.restore();
      } else {
        ctx.beginPath(); ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
        ctx.fillStyle = f.rose ? "rgba(245,179,211,.75)" : "rgba(244,248,255,.8)";
        ctx.fill();
      }
    }
    // Poudreuse (neige secouée des boutons et cadres, éclats au clic)
    for (let i = poudre.length - 1; i >= 0; i--) {
      const p = poudre[i];
      p.vy += .12; p.vx *= .98; p.x += p.vx; p.y += p.vy; p.vie -= 1;
      if (p.vie <= 0 || p.y > innerHeight + 10) { poudre.splice(i, 1); continue; }
      ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(244,248,255,${Math.min(1, p.vie / 30)})`;
      ctx.fill();
    }
    requestAnimationFrame(anim);
  }

  const souris = { x: -999, y: -999 };
  addEventListener("mousemove", e => { souris.x = e.clientX; souris.y = e.clientY; });
  document.addEventListener("mouseleave", () => { souris.x = souris.y = -999; });

  const poudre = [];
  function jeterNeige(x, y, largeur, nb, force) {
    for (let i = 0; i < nb; i++) {
      poudre.push({
        x: x + Math.random() * largeur, y: y + Math.random() * 4,
        vx: (Math.random() - .5) * force, vy: -Math.random() * force * .8,
        r: .8 + Math.random() * 1.8, vie: 45 + Math.random() * 35
      });
    }
  }

  // Survoler un bouton ou un cadre enneigé fait tomber un peu de neige
  const enneiges = document.querySelectorAll(".enneige, .nav-liens > li > a, .nav-liens summary");
  enneiges.forEach(el => {
    el.addEventListener("mouseenter", () => {
      if (el.classList.contains("secoue")) return;
      const r = el.getBoundingClientRect();
      jeterNeige(r.left + 6, r.top - 4, r.width - 12, Math.min(26, 8 + r.width / 25), 2.2);
      el.classList.add("secoue");
      setTimeout(() => el.classList.remove("secoue"), 600);
    });
  });

  // Fin de l'animation de dépôt : la neige reste ensuite en place pour de bon
  setTimeout(() => document.body.classList.remove("chargement"), 1300);

  taille();
  if (!matchMedia("(prefers-reduced-motion: reduce)").matches) anim();
  let tm; addEventListener("resize", () => { clearTimeout(tm); tm = setTimeout(() => { taille(); guirlande(); }, 150); });


  // Décompte après un vote : retenu par ton navigateur, simple repère
  (function () {
    const lire = cle => { try { return Number(localStorage.getItem("vote-" + cle)) || 0; } catch (e) { return 0; } };
    const ecrire = cle => { try { localStorage.setItem("vote-" + cle, Date.now()); } catch (e) {} };
    const format = ms => {
      const min = Math.ceil(ms / 60000), h = Math.floor(min / 60), m = min % 60;
      return h ? `${h} h ${String(m).padStart(2, "0")}` : `${m} min`;
    };
    const cartes = document.querySelectorAll(".vote-carte");
    if (!cartes.length) return;
    function maj() {
      cartes.forEach(carte => {
        const cle = carte.dataset.cle, attente = Number(carte.dataset.attente) * 60000;
        const reste = lire(cle) + attente - Date.now();
        const lien = carte.querySelector(".vote-lien");
        const rythme = carte.querySelector(".vote-rythme");
        if (!rythme.dataset.texte) rythme.dataset.texte = rythme.textContent;
        if (reste > 0) {
          carte.classList.add("en-attente");
          lien.textContent = "Déjà voté";
          rythme.textContent = "Prochain vote dans " + format(reste);
        } else {
          carte.classList.remove("en-attente");
          lien.textContent = "Voter";
          rythme.textContent = rythme.dataset.texte;
        }
      });
    }
    cartes.forEach(carte => carte.querySelector(".vote-lien").addEventListener("click", () => { ecrire(carte.dataset.cle); setTimeout(maj, 50); }));
    maj();
    setInterval(maj, 30000);
  })();

  // Sommaire : surligne la rubrique en cours de lecture
  (function () {
    const liens = [...document.querySelectorAll(".sommaire a")];
    if (!liens.length || !("IntersectionObserver" in window)) return;
    const obs = new IntersectionObserver(entrees => {
      entrees.forEach(e => {
        if (e.isIntersecting) liens.forEach(a => a.classList.toggle("ici", a.getAttribute("href") === "#" + e.target.id));
      });
    }, { rootMargin: "-20% 0px -70% 0px" });
    document.querySelectorAll(".wiki-article h2[id]").forEach(h => obs.observe(h));
  })();
