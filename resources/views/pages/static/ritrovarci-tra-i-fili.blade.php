<style>
  .quote-accent-border {
    border-left: 4px solid #f68e13 !important;
    padding-left: 2.5rem !important; /* Spazio tra il bordo a sinistra, le virgolette e il testo */
  }

  @media (min-width: 768px) {
    .quote-accent-border {
      padding-left: 3.5rem !important;
    }
  }

  .quote-mark-large {
    display: block;
    font-family: Georgia, Cambria, "Times New Roman", Times, serif;
    font-size: 7rem !important;
    line-height: 0.65 !important;
  }

  @media (min-width: 768px) {
    .quote-mark-large {
      font-size: 9rem !important;
      line-height: 0.6 !important;
    }
  }  
</style>

<div class="mx-auto max-w-6xl space-y-12 p-4">
  <!-- Blocco 1 -->
  <div class="space-y-6">
    <div class="grid grid-cols-1 items-center gap-6 md:grid-cols-2">
      <!-- Sinistra: linea #f68e13 + virgoletta grigio chiaro in alto a sinistra -->
      <blockquote class="quote-accent-border relative py-2 text-gray-800">
        <span
            aria-hidden="true"
            class="quote-mark-large pointer-events-none select-none text-gray-200"
        >&ldquo;</span>

        <p class="-mt-6 text-base italic leading-relaxed md:-mt-8">
            La creatività nasce quando un'idea semplice incontra il tempo necessario per prendere forma.
        </p>
     </blockquote>

      <!-- Destra: testo normale -->
      <div class="text-sm leading-relaxed text-gray-600">
        <p>
          Qui puoi inserire il testo di approfondimento della colonna di destra, con spiegazioni, orari o dettagli aggiuntivi relativi alla sezione.
        </p>
      </div>
    </div>

    <!-- Sotto: immagine -->
    <div class="h-72 w-full overflow-hidden md:h-96">
    <img decoding="async" width="100" height="86" src="https://www.raggomitolando.com/wp-content/uploads/2021/04/pecora_verde_100_quote.png" alt="">
    </div>
  </div>

  <!-- Blocco 2 (ripetuto) -->
  <div class="space-y-6">
    <div class="grid grid-cols-1 items-center gap-6 md:grid-cols-2">
      <!-- Sinistra: linea #f68e13 + virgoletta grigio chiaro in alto a sinistra -->
      <blockquote class="quote-accent-border relative py-2 text-gray-800">
        <span
            aria-hidden="true"
            class="quote-mark-large pointer-events-none select-none text-gray-200"
        >&ldquo;</span>

        <p class="-mt-6 text-base italic leading-relaxed md:-mt-8">
            La creatività nasce quando un'idea semplice incontra il tempo necessario per prendere forma.
        </p>
        </blockquote>

      <!-- Destra: testo normale -->
      <div class="text-sm leading-relaxed text-gray-600">
        <p>
          Secondo blocco di testo sulla colonna di destra, affiancato alla citazione a sinistra e seguito dall'immagine sottostante.
        </p>
      </div>
    </div>

    <!-- Sotto: immagine -->
    <div class="h-72 w-full overflow-hidden md:h-96">
    <img decoding="async" width="100" height="86" src="https://www.raggomitolando.com/wp-content/uploads/2021/04/pecora_azzurra_100_quote.png" alt="">
    </div>
  </div>
</div>
