@component('layouts.storefront', [
    'title' => $page->meta_title ?: $page->translate('title'),
    'metaDescription' => $page->meta_description,
])
    <div class="max-w-4xl mx-auto py-12 px-4">
        <h1 class="text-3xl font-bold mb-6">
            {{ $page->translate('title') }}
        </h1>

        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2 rounded-lg p-4">
            <p>I nostri laboratori verranno attivati con un minimo di 3 iscritti</p>
            <p>Il costo dei LABORATORI tenuti da noi, ovvero Scuola di maglia e Scuola di uncinetto, è di 20 euro, materiali   esclusi</p>
            <p>PRENOTAZIONE OBBLIGATORIA tramite mail o telefonando o scrivendo al 375 7172431</p>
            <p>I KAL prevedono solamente l’acquisto del filato</p> 
            <p>Per iscriversi ai WORKSHOP tenuti da ALTRE-I scrivere o telefonare ai numeri specifici nei box sottostanti</p>
            <p>vi aspettiamo</p>
          </div>

          @foreach ($page->json_source ?? [] as $row)
                @php
                    $colNum = (int) ($row['col_num'] ?? 1);
                    $attributes = $row['attributes'] ?? [];
                    $gridColsClass = match ($colNum) {
                        2 => 'rounded-lg p-4',
                        default => 'sm:col-span-2 rounded-lg p-4',
                    };
                @endphp

                @if (!empty($attributes))
                    @foreach ($attributes as $item)
                      <div class="{{ $gridColsClass }}">
                          @include('pages.partials.event-card', [
                                  'item' => $item
                                  ])
                      </div>
                    @endforeach
                @endif
          @endforeach
          
          <!-- Riga 2: 2 colonne -->
          <div class="xrounded-lg p-4">
              <h2 class="mb-6 text-sm font-semibold text-heading uppercase color-primary">Iscrizione ai laboratori</h2>
              Vi chiediamo il saldo anticipato dell’intera quota per l’iscrizione al corso. Se il laboratorio fosse annullato da parte nostra sarete rimborsati dell’intera quota oppure, a vostra scelta, emetteremo un buono di durata illimitata presso il nostro negozio o sul nostro e-commerce. Chi intendesse disdire la propria partecipazione al laboratorio otterrà il rimborso completo della quota solo indicando un altro partecipante
          </div>
          <div class="rounded-lg p-4">
              <h2 class="mb-6 text-sm font-semibold text-heading uppercase color-primary">Non hai trovato il tuo laboratorio? La matassa si dipana: Gruppi di aiuto</h2>
              <p>Vorresti sferruzzare ma non sai da che parte cominciare? Ti piace un modello ma hai bisogno di una mano? Il tuo lavoro ha un problema che non sai come risolvere? Ci siamo noi!</p>
              <p>Lezioni individuali</p>
              <p>Costo 24 euro, data e ora la concordiamo insieme!</p>
          </div>
      
    </div>
@endcomponent