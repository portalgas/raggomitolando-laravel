<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;
use Lunar\FieldTypes\Text;
use Lunar\FieldTypes\TranslatedText;
use Lunar\Models\Collection;
use Lunar\Models\Product;
use Lunar\Models\Url;
use App\Models\Page;

class ImportWoosMoreDatasCommand extends Command
{
    /*
     * php artisan app:import-more-datas
     */
    protected $signature = 'app:import-more-datas';

    /**
     * La descrizione del comando.
     */
    protected $description = 'Da WP prende le descrizioni delle categorie';

    public function handle(): int
    {
    
        $this->info('Connessione al database esterno...');

        $this->_setModels();
        $this->_setProductMetaTag();
        $this->_setCollectionsDescription();

        return self::SUCCESS;
    }


    private function _setModels() {
        $this->info('setModels');

        $models = [];
        $i=0;
        $models[$i] = "morbido-pizzo-ai-ferri";
        $i++;
        $models[$i] = "melt-the-ice-hat";
        $i++;
        $models[$i] = "workshop-per-emporium";
        $i++;
        $models[$i] = "calzino-di-primo-mattino";
        $i++;
        $models[$i] = "slipstravaganza-di-steven-west";
        $i++;
        $models[$i] = "kit-warm-ultraleggeri";
        $i++;
        $models[$i] = "palu-di-dario-tubiana";
        $i++;
        $models[$i] = "guanti-ai-ferri-per-tutt";
        $i++;
        $models[$i] = "la-mia-prima-fascia-ai-ferri";
        $i++;
        $models[$i] = "morbide-ferri-due-modelli";
        $i++;
        $models[$i] = "maglione-sportivo-per-piccoli-e-grandicelli";
        $i++;
        $models[$i] = "quattro-cappelli-facili-lavorati-ai-ferri-circolari";
        $i++;
        $models[$i] = "berretto-fantasia";
        $i++;
        $models[$i] = "slipstravaganza";
        $i++;
        $models[$i] = "understatement-modello-maglia-ferri-circolari";
        $i++;
        $models[$i] = "tanti-punti-diversi-vuoi-imparare";
        $i++;
        $models[$i] = "scialli-alluncinetto";
        $i++;
        $models[$i] = "i-miei-progetti-pelosi";
        $i++;
        $models[$i] = "rigatura-perfetta-sabela-isabell-kraemer";
        $i++;
        $models[$i] = "morbida-canotta-argil";
        $i++;
        $models[$i] = "borsa-a-reta-alluncinetto";
        $i++;
        $models[$i] = "bandierine-alluncinetto-party-perfetto";
        $i++;
        $models[$i] = "cosa-mi-serve-per-cominciare-lindispensabile-ai-ferri";
        $i++;
        $models[$i] = "scialli-a-tutto-colore";
        $i++;
        $models[$i] = "il-mio-primo-cardigan-per-bebe";
        $i++;
        $models[$i] = "prova-il-colorwork";
        $i++;
        $models[$i] = "la-tua-perfetta-tavolozza";
        $i++;
        $models[$i] = "cappelli-baby-principianti";
        $i++;
        $models[$i] = "pattern-canotta-estiva";
        $i++;
        $models[$i] = "19735-2";

        try {
            foreach($models as $model) {

                $result = DB::connection('external_db')
                                    ->selectOne('SELECT * FROM to_posts WHERE post_name = :post_name', ['post_name' => $model]);

                $this->info('ricerco articolo con slug ['.$model.']');
                if(empty($result)) {
                    $this->errore('nessun articolo con slug ['.$model.']');
                    continue;
                }

                list($content, $products_relations_ids) = $this->_getProductsRelations($result->post_content);
                
                $page = Page::create([
                    'title' => [
                        'it' => $result->post_title,
                    ],
                    'slug' => $model,
                    'content' =>  [
                        'it' => $content,
                    ],
                    'json_content' => $products_relations_ids,
                    'type' => 'model',
                    'is_published' => true,
                    'meta_title' => $result->post_title,
                    'meta_description' => 'Su Raggomitolando trovi articoli con modelli lavorati ai ferri, circolari o in piano, pattern per principianti ed esperte, scoprili tutti!'
                ]);

            } // end foreach($models as $model)

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Errore durante la query: ' . $e->getMessage());
            return self::FAILURE;
        }
    }    

    private function _setProductMetaTag() {
        $this->info('_setProductMetaTag');

        try {
            $results = DB::connection('external_db')
                ->select('SELECT 
                            post_id, meta_value, post_name 
                        FROM to_postmeta, to_posts 
                        WHERE 
                            to_postmeta.post_id = to_posts.id
                            and meta_key = :meta_key
                            and post_type = :post_type', 
                    ['meta_key' => '_yoast_wpseo_metadesc', 'post_type' => 'product']);

            $this->info('Record trovati: ' . count($results));

            foreach ($results as $result) {
                dump('tratto post_name '.$result->post_name);

                $url = Url::where('slug', $result->post_name)
                    ->where('element_type', (new Product)->getMorphClass())
                    ->with('element')
                    ->first();

                if(empty($url)) continue;
                
                $product = $url->element;

                $attributeData = $product->attribute_data;
                // Recupera le traduzioni esistenti se già presenti, altrimenti crea una collection vuota
                $translations = isset($attributeData['meta_description']) && $attributeData['meta-description'] instanceof TranslatedText
                    ? $attributeData['meta_description']->getValue()
                    : collect();

                $translations->put('it', new Text($result->meta_value));
                $attributeData['meta_description'] = new TranslatedText($translations);

                $product->attribute_data = $attributeData;
                $product->save();
            }
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Errore durante la query: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    private function _setCollectionsDescription() {
        $this->info('setCollectionsDescription');

        try {
            $results = DB::connection('external_db')
                ->select('SELECT * FROM to_terms, to_term_taxonomy WHERE to_terms.term_id = to_term_taxonomy.term_id and taxonomy = :taxonomy', ['taxonomy' => 'product_cat']);

            $this->info('Record trovati: ' . count($results));

            foreach ($results as $result) {
                dump('tratto slug '.$result->slug);

                if(empty($result->description)) continue;

                $url = Url::where('slug', $result->slug)
                        ->where('element_type', (new Collection)->getMorphClass())
                        ->first();

                if(empty($url)) continue;

                $collection = $url->element;
                
                $attributeData = $collection->attribute_data;
                // Recupera le traduzioni esistenti se già presenti, altrimenti crea una collection vuota
                $translations = isset($attributeData['description']) && $attributeData['description'] instanceof TranslatedText
                    ? $attributeData['description']->getValue()
                    : collect();

                $translations->put('it', new Text($result->description));
                $attributeData['description'] = new TranslatedText($translations);

                $collection->attribute_data = $attributeData;
                $collection->save();

            }
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Errore durante la query: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    private function _getProductsRelations(string $post_content): array {
        
        // estraggo l'eventuale [products ids ="10006,17767,5100,4870 columns=3"]
        $ids = [];
        if (!preg_match('/\[products\b[^\]]*\bids\s*=\s*["\']([^"\']+)["\'][^\]]*\]/i', $post_content, $matches)) {
            return [$post_content, $ids];
        }
    
        preg_match('/[\d,\s]+/', $matches[1], $numMatches);
        $rawIds = $numMatches[0] ?? '';
    
        $ids = Str::of($rawIds)
            ->explode(',')
            ->map(fn (string $id): int => (int) trim($id))
            ->filter(fn (int $id): bool => $id > 0)
            ->values()
            ->all();
    
        // dagli id di wp ricerco di id prodotti di lunar
        if(!empty($ids)) {
            try {
                $results = DB::connection('external_db')
                                ->table('to_posts')
                                ->whereIntegerInRaw('id', $ids)
                                ->pluck('post_name');
    
                $this->info('Record trovati su wp: ' . count($results));
                $ids = [];
                foreach ($results as $post_name) {
                    $url = Url::where('slug', $post_name)
                        ->where('element_type', (new Product)->getMorphClass())
                        ->with('element')
                        ->first();

                    if(empty($url)) continue;
            
                    $product = $url->element;
    
                    $ids[] = $product->id;               
                }
            } catch (Throwable $e) {
                $this->error('Errore durante la query: ' . $e->getMessage());
            }                
        } // if(!empty($ids))

        $post_content = str_replace($matches[0], '', $post_content);

        return [$post_content, $ids];
    }
}