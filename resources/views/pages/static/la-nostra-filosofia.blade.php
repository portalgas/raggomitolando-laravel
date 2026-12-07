<style>
  .flip-scene {
    perspective: 1000px;
  }
  .flip-card {
    position: relative;
    width: 100%;
    height: 100%;
    transform-style: preserve-3d;
    transition: transform 0.6s ease;
  }
  .flip-scene:hover .flip-card {
    transform: rotateY(180deg);
  }
  .flip-face {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    overflow: hidden;
  }
  .flip-back {
    transform: rotateY(180deg);
  }
</style>

<div class="mx-auto max-w-6xl space-y-6 p-4">
  <!-- Riga 1 (altezza fissa): Testo a sinistra, Card flip a destra -->
  <div class="grid grid-cols-1 gap-6 md:h-80 md:grid-cols-2">
    <div class="flex h-full flex-col justify-center bg-gray-50 p-6">
      <h2 class="text-xl font-semibold text-gray-900">Titolo sezione sinistra</h2>
      <p class="mt-2 text-sm leading-relaxed text-gray-600">
        Testo della prima riga. Passa sopra l'immagine a destra per girare la card e leggere il testo sul retro.
      </p>
    </div>

    <div class="flip-scene h-72 w-full md:h-full">
      <div class="flip-card">
        <!-- Fronte: Immagine + Titolo al centro -->
        <div class="flip-face bg-gray-800">
          <img
            src="https://picsum.photos/id/1/1200/800"
            alt="Immagine prima riga"
            class="block h-full w-full object-cover"
          >
          <div class="absolute inset-0 bg-black/45"></div>
          <div class="absolute inset-0 flex items-center justify-center p-6 text-center">
            <h3 class="text-xl font-bold text-white">Titolo al centro</h3>
          </div>
        </div>

        <!-- Retro: Testo all'hover -->
        <div class="flip-back flip-face flex flex-col items-center justify-center bg-gray-900 p-6 text-center text-white">
          <h4 class="text-lg font-semibold">Dettaglio prima card</h4>
          <p class="mt-2 text-sm text-gray-200">
            Testo visibile quando passi il cursore sopra la card.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Riga 2 (altezza fissa): Card flip a sinistra, Testo a destra -->
  <div class="grid grid-cols-1 gap-6 md:h-80 md:grid-cols-2">
    <div class="flip-scene h-72 w-full md:h-full">
      <div class="flip-card">
        <!-- Fronte: Immagine + Titolo al centro -->
        <div class="flip-face bg-gray-800">
          <img
            src="https://picsum.photos/id/2/1200/800"
            alt="Immagine seconda riga"
            class="block h-full w-full object-cover"
          >
          <div class="absolute inset-0 bg-black/45"></div>
          <div class="absolute inset-0 flex items-center justify-center p-6 text-center">
            <h3 class="text-xl font-bold text-white">Secondo titolo centrale</h3>
          </div>
        </div>

        <!-- Retro: Testo all'hover -->
        <div class="flip-back flip-face flex flex-col items-center justify-center bg-gray-900 p-6 text-center text-white">
          <h4 class="text-lg font-semibold">Dettaglio seconda card</h4>
          <p class="mt-2 text-sm text-gray-200">
            Testo visibile quando passi il cursore sopra la seconda card.
          </p>
        </div>
      </div>
    </div>

    <div class="flex h-full flex-col justify-center bg-gray-50 p-6">
      <h2 class="text-xl font-semibold text-gray-900">Titolo sezione destra</h2>
      <p class="mt-2 text-sm leading-relaxed text-gray-600">
        Seconda riga con altezza fissa: card flip a sinistra e testo a destra.
      </p>
    </div>
  </div>
</div>