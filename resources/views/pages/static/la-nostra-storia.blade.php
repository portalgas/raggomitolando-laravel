<style>
  .timeline-wrapper {
    position: relative;
  }

  /* Linea su mobile: allineata al centro del cerchio da 64px (w-16) */
  .timeline-line {
    position: absolute;
    top: 0;
    bottom: 0;
    left: 2rem;
    width: 3px;
    background-color: #e5e7eb;
    transform: translateX(-50%);
    z-index: 0;
  }

  /* Linea su desktop: esattamente al centro */
  @media (min-width: 768px) {
    .timeline-line {
      left: 50%;
    }
  }

  .timeline-circle {
    width: 4rem;      /* 64px */
    height: 4rem;     /* 64px */
    flex-shrink: 0;
    border-radius: 9999px;
    border: 4px solid #f68e13;
    background-color: #ffffff;
    overflow: hidden;
    position: relative;
    z-index: 10;
  }

  @media (min-width: 768px) {
    .timeline-circle {
      width: 5rem;    /* 80px */
      height: 5rem;   /* 80px */
    }
  }
</style>

<div class="mx-auto max-w-6xl px-4 py-8">
  <div class="timeline-wrapper">
    <!-- Linea verticale -->
    <div class="timeline-line" aria-hidden="true"></div>

    <div class="space-y-12">
      <!-- PUNTO 1: Testo a DESTRA -->
      <div class="grid grid-cols-[4rem_1fr] items-center gap-4 md:grid-cols-[1fr_auto_1fr] md:gap-8">
        <!-- Sinistra (vuota su desktop) -->
        <div class="hidden md:block"></div>

        <!-- Centro / Linea: Cerchio con immagine -->
        <div class="flex justify-center">
          <div class="timeline-circle shadow-sm">
            <img
              src="https://picsum.photos/id/101/300/300"
              alt="Tappa 1"
              class="block h-full w-full object-cover"
            >
          </div>
        </div>

        <!-- Destra: Titolo e testo -->
        <div class="md:text-left">
          <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Tappa 01</span>
          <h3 class="mt-1 text-xl font-semibold text-gray-900">Titolo primo evento</h3>
          <p class="mt-2 text-sm leading-relaxed text-gray-600">
            Primo punto con titolo e testo a destra della linea centrale.
          </p>
        </div>
      </div>

      <!-- PUNTO 2: Testo a SINISTRA -->
      <div class="grid grid-cols-[4rem_1fr] items-center gap-4 md:grid-cols-[1fr_auto_1fr] md:gap-8">
        <!-- Sinistra su desktop: Titolo e testo -->
        <div class="col-start-2 md:col-start-1 md:text-right">
          <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Tappa 02</span>
          <h3 class="mt-1 text-xl font-semibold text-gray-900">Titolo secondo evento</h3>
          <p class="mt-2 text-sm leading-relaxed text-gray-600">
            Secondo punto con titolo e testo a sinistra della linea centrale su desktop.
          </p>
        </div>

        <!-- Centro / Linea: Cerchio con immagine -->
        <div class="col-start-1 row-start-1 flex justify-center md:col-start-2 md:row-start-1">
          <div class="timeline-circle shadow-sm">
            <img
              src="https://picsum.photos/id/102/300/300"
              alt="Tappa 2"
              class="block h-full w-full object-cover"
            >
          </div>
        </div>

        <!-- Destra (vuota su desktop) -->
        <div class="hidden md:block"></div>
      </div>

      <!-- PUNTO 3: Testo a DESTRA -->
      <div class="grid grid-cols-[4rem_1fr] items-center gap-4 md:grid-cols-[1fr_auto_1fr] md:gap-8">
        <!-- Sinistra (vuota su desktop) -->
        <div class="hidden md:block"></div>

        <!-- Centro / Linea: Cerchio con immagine -->
        <div class="flex justify-center">
          <div class="timeline-circle shadow-sm">
            <img
              src="https://picsum.photos/id/103/300/300"
              alt="Tappa 3"
              class="block h-full w-full object-cover"
            >
          </div>
        </div>

        <!-- Destra: Titolo e testo -->
        <div class="md:text-left">
          <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Tappa 03</span>
          <h3 class="mt-1 text-xl font-semibold text-gray-900">Titolo terzo evento</h3>
          <p class="mt-2 text-sm leading-relaxed text-gray-600">
            Terzo punto con titolo e testo nuovamente a destra della linea centrale.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>