<?php namespace Rw\Impulsabalears\Models;

use Model;
use RainLab\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use \October\Rain\Database\Traits\Hashable;

/**
 * Model
 */

class ImportArticles extends \Backend\Models\ImportModel
{
    /**
     * @var array The rules to be applied to the data.
     */
    public $rules = [];

    public function __construct()
    {
        parent::__construct();
        //  BackendMenu::setContext('RainLab.User', 'user', 'pagess');
    }

    public function importData($results, $sessionKey = null)
    {
        foreach ($results as $row => $data) {
            try {
                $exist = Article::where('slug', $data['slug'])->first();
                $exist_lang = Article::where('lang_id', $data['lang_id'])->first();

                if (!$exist) {
                    if ($data['state'] == 1) {
                        if (!$exist_lang) {
                            $article = new Article;
                            if ($data['catid'] == 91) {
                                $article->translateContext('es');
                            } elseif ($data['catid'] == 90) {
                                $article->translateContext('ca');
                            }
                            $article->title = $data['title'];
                            $article->content = $data['content'];
                            $article->slug = $data['slug'];
                            $article->published_at = $data['published_at'];
                            $article->lang_id = $data['lang_id'];
                            $article->save();
                        } else {
                            if ($data['catid'] == 91) {
                                $exist_lang->translateContext('es');
                            } elseif ($data['catid'] == 90) {
                                $exist_lang->translateContext('ca');
                            }
                            $exist_lang->title = $data['title'];
                            $exist_lang->content = $data['content'];
                            $exist_lang->slug = $data['slug'];
                            $exist_lang->save();
                        }
                    }
                } else {
                    if ($data['catid'] == 91) {
                        $exist->translateContext('es');
                    } elseif ($data['catid'] == 90) {
                        $exist->translateContext('ca');
                    }
                    $exist->title = $data['title'];
                    $exist->content = $data['content'];
                    $exist->slug = $data['slug'];
                    $exist->published_at = $data['published_at'];
                    $exist->lang_id = $data['lang_id'];

                    $exist->save();
                }

                $this->logUpdated();
            }
            catch (\Exception $ex) {
                Log::error( ' error ' .$ex->getMessage());

                $this->logError($row, $ex->getMessage());
            }
        }


    }
}
