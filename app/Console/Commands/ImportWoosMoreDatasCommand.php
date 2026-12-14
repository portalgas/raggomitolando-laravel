<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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

        $this->_setModels();exit;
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
        $models[$i] = "slipstravaganza-di-steven-west";
        $i++;
        $models[$i] = "workshop-per-emporium";
        $i++;
        $models[$i] = "la-mia-prima-fascia-ai-ferri";
        $i++;
        $models[$i] = "morbide-ferri-due-modelli";

        try {
            foreach($models as $model) {

                $result = DB::connection('external_db')
                                    ->selectOne('SELECT * FROM to_posts WHERE post_name = :post_name', ['post_name' => $model]);

                $this->info('ricerco articolo con slug ['.$model.']');
                if(empty($result)) {
                    $this->errore('nessun articolo con slug ['.$model.']');
                    continue;
                }

                $page = Page::create([
                    'title' => [
                        'it' => $result->post_title,
                    ],
                    'slug' => $model,
                    'content' =>  [
                        'it' => $result->post_content,
                    ],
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
                        FROM wp_raggomitolando.to_postmeta, to_posts 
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
}