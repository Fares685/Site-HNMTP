<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>HNMTP – Contact & Devis</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root{
      --hn-yellow:#facc15;
      --hn-bg:#f7f7f5;
    }
    @keyframes slow-zoom {
      from { transform: scale(1.03);}
      to   { transform: scale(1.08);}
    }
  </style>
</head>

<body class="bg-white text-slate-900">

<!-- =======================
       HEADER
======================== -->
<header class="border-b border-slate-200 bg-white/90 backdrop-blur sticky top-0 z-30">
  <div class="container mx-auto flex items-center justify-between px-6 py-4">
    <div class="flex items-center gap-2">
      <div class="h-8 w-8 rounded-lg bg-[var(--hn-yellow)]">
        <img src="logo.png">
      </div>
      <span class="text-lg font-bold tracking-tight">HNMTP</span>
    </div>
    <nav class="hidden md:flex gap-6 text-sm font-medium">
      <a href="index.html" class="hover:text-[var(--hn-yellow)] transition">Accueil</a>
      <a href="services.html" class="hover:text-[var(--hn-yellow)] transition">Services</a>
      <a href="partenaires.html" class="hover:text-[var(--hn-yellow)] transition">Partenaires</a>
      <a href="contact.html" class="text-[var(--hn-yellow)] border-b-2 border-[var(--hn-yellow)] pb-1">
        Contact & devis
      </a>
    </nav>
  </div>
</header>

<!-- =======================
       HERO TYPE DME
======================== -->
<section class="bg-[var(--hn-bg)]">
  <div class="container mx-auto px-6 py-12 lg:py-16 grid gap-10 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] items-center">

    <!-- Colonne texte -->
    <div>
      <p class="text-xs font-semibold tracking-[0.18em] uppercase text-[var(--hn-yellow)]">
        DEVIS GRATUIT SOUS 24–48H
      </p>
      <h1 class="mt-3 text-3xl md:text-4xl lg:text-5xl font-extrabold tracking-tight">
        Parlez-nous de votre projet de travaux
      </h1>
      <p class="mt-4 text-slate-600 text-sm md:text-base max-w-xl">
        Terrassement, enrobés, assainissement, réseaux ou bordures : décrivez-nous votre chantier,
        nous revenons vers vous rapidement avec un premier retour et un devis détaillé.
      </p>

      <div class="mt-6 flex flex-wrap gap-3 text-xs md:text-sm text-slate-700">
        <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 border border-slate-200">
          <span class="text-lg">✅</span> Devis clair et détaillé
        </span>
        <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 border border-slate-200">
          <span class="text-lg">✅</span> Intervention 130 km autour de Rive-de-Gier
        </span>
        <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 border border-slate-200">
          <span class="text-lg">✅</span> Équipe expérimentée
        </span>
      </div>

      <a href="#formulaire"
         class="mt-7 inline-flex items-center justify-center gap-2 rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800 transition shadow-md">
        Décrire mon projet ↗
      </a>
    </div>

    <!-- Colonne image + stats comme DME -->
    <div class="grid gap-4 lg:gap-6">
      <div class="rounded-3xl bg-white shadow-md overflow-hidden border border-slate-200">
        <img
          src="https://images.unsplash.com/photo-1581093806997-124204d9fa9d?q=80&w=1200&auto=format&fit=crop"
          alt="Chantier HNMTP"
          class="h-56 w-full object-cover animate-[slow-zoom_18s_ease-in-out_infinite_alternate]"
        >
      </div>

      <div class="rounded-3xl bg-white shadow-md border border-slate-200 px-8 py-6 flex flex-col justify-center gap-4">
        <div class="text-xs uppercase tracking-wide text-slate-500 mb-1">
          Quelques chiffres HNMTP
        </div>

        <div class="space-y-4 text-sm">
          <div>
            <div class="text-[11px] uppercase tracking-wide text-slate-500">Chantiers/an</div>
            <div class="mt-1 text-3xl font-extrabold">
              +<span data-counter data-target="80">0</span>
            </div>
          </div>
          <div>
            <div class="text-[11px] uppercase tracking-wide text-slate-500">Satisfaction</div>
            <div class="mt-1 text-3xl font-extrabold">
              <span data-counter data-target="100">0</span> %
            </div>
          </div>
          <div>
            <div class="text-[11px] uppercase tracking-wide text-slate-500">Délais tenus</div>
            <div class="mt-1 text-3xl font-extrabold">
              <span data-counter data-target="95">0</span> %
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- =======================
       FORMULAIRE PRINCIPAL
======================== -->
<section id="formulaire" class="py-14 bg-white">
  <div class="container mx-auto px-6 grid gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.95fr)] items-start">

    <!-- Bloc texte à gauche (rassurance) -->
    <div class="space-y-6">
      <div>
        <h2 class="text-2xl md:text-3xl font-bold">Décrivez votre projet en 2 minutes</h2>
        <p class="mt-2 text-sm md:text-base text-slate-600 max-w-xl">
          Plus vous nous donnez d’informations, plus notre retour sera précis&nbsp;:
          type de travaux, surface approximative, accès, photos éventuelles…
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-sm text-slate-700">
        <h3 class="font-semibold mb-2">Ce que vous recevez :</h3>
        <ul class="space-y-1.5">
          <li>• Un premier échange téléphonique pour valider le besoin.</li>
          <li>• Un devis détaillé, avec les grandes étapes du chantier.</li>
          <li>• Une estimation de planning selon votre délai souhaité.</li>
        </ul>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-6 text-sm shadow-sm">
        <h3 class="font-semibold mb-2">Contact direct</h3>
        <p class="text-slate-700">
          Tél. : <a href="tel:+33774841337" class="font-semibold underline decoration-[var(--hn-yellow)] decoration-2 underline-offset-4">
            07 74 84 13 37
          </a><br>
          Email : contact@hnmtp.com<br>
          Adresse : 6 Rue De La Liberté, 42800 Rive-de-Gier
        </p>

        <a
          href="https://wa.me/33774841337?text=Bonjour,%20j’aimerais%20un%20devis%20pour%20des%20travaux%20(HNMTP)."
          class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-green-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-green-400 transition"
        >
          💬 Envoyer un message WhatsApp
        </a>
      </div>
    </div>

    <!-- Formulaire dans carte blanche à droite -->
    <div class="rounded-3xl border border-slate-200 bg-white p-7 md:p-8 shadow-[0_22px_45px_rgba(15,23,42,0.12)]">
      <h2 class="text-lg md:text-xl font-bold">Formulaire de contact & devis</h2>
      <p class="mt-1 text-sm text-slate-600">
        Remplissez ce formulaire, votre logiciel de messagerie s’ouvrira avec votre demande pré-remplie.
      </p>

      <form
        action="send.php"
        method="POST"
        class="mt-6 space-y-4 text-sm"
      >
        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nom / Prénom *</label>
            <input
              name="Nom"
              required
              placeholder="Ex : Dupont Pierre"
              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-[var(--hn-yellow)] focus:border-[var(--hn-yellow)]"
            >
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Téléphone *</label>
            <input
              name="Téléphone"
              required
              placeholder="Votre numéro"
              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-[var(--hn-yellow)] focus:border-[var(--hn-yellow)]"
            >
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
          <input
            name="Email"
            type="email"
            placeholder="vous@exemple.fr"
            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-[var(--hn-yellow)] focus:border-[var(--hn-yellow)]"
          >
        </div>

        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Type de projet *</label>
            <select
              name="Type de projet"
              required
              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-[var(--hn-yellow)] focus:border-[var(--hn-yellow)]"
            >
              <option value="">Sélectionner...</option>
              <option>Terrassement & VRD</option>
              <option>Enrobés / Bétons décoratifs</option>
              <option>Assainissement (EU/EP)</option>
              <option>Réseaux secs / Fibre</option>
              <option>Bordures & aménagements</option>
              <option>Autre projet TP</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Localisation du chantier *</label>
            <input
              name="Localisation"
              required
              placeholder="Ville / code postal"
              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-[var(--hn-yellow)] focus:border-[var(--hn-yellow)]"
            >
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Votre message *</label>
          <textarea
            name="Message"
            required
            rows="4"
            placeholder="Surface, type de travaux, accès (largeur, pente...), délai souhaité..."
            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 outline-none resize-y focus:ring-2 focus:ring-[var(--hn-yellow)] focus:border-[var(--hn-yellow)]"
          ></textarea>
        </div>

        <div class="pt-2 space-y-2">
          <button
            type="submit"
            class="w-full rounded-full bg-slate-900 px-4 py-3 text-sm md:text-base font-semibold text-white
                   shadow-md hover:bg-slate-800 transition transform hover:-translate-y-[1px]"
          >
            Envoyer ma demande de devis
          </button>
          <p class="text-[11px] text-slate-500 text-center">
            Astuce : vous pouvez aussi joindre des photos directement dans votre email après ouverture.
          </p>
        </div>
      </form>
    </div>

  </div>
</section>

<!-- =======================
       FOOTER
======================== -->
<footer class="border-t border-slate-200 bg-white py-8 text-center text-sm text-slate-600">
  © HNMTP — SIREN 929 391 274 — APE 43.12A
</footer>

<!-- =======================
       BULLE WHATSAPP
======================== -->
<a
  href="https://wa.me/33774841337?text=Bonjour,%20je%20souhaite%20être%20recontacté%20pour%20un%20devis."
  class="fixed bottom-5 right-5 z-40 grid h-12 w-12 place-items-center rounded-full bg-green-500 text-white
         text-xl shadow-lg hover:scale-105 transition"
  aria-label="Contacter HNMTP sur WhatsApp"
>
  ✆
</a>

<!-- =======================
       JS ANIMATION COMPTEURS
======================== -->
<script>
  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length) {
    const animateCounter = (el) => {
      const target = parseInt(el.dataset.target, 10) || 0;
      let start = 0;
      const duration = 1200;
      const startTime = performance.now();

      const step = (now) => {
        const progress = Math.min(1, (now - startTime) / duration);
        const value = Math.floor(progress * target);
        el.textContent = value;
        if (progress < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };

    const io = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });

    counters.forEach((el) => io.observe(el));
  }
</script>

</body>
</html>
