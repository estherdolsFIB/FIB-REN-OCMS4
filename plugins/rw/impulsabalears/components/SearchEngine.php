<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Cms\Classes\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Redirect;
use October\Rain\Support\Facades\Input;
use RainLab\Translate\Classes\Translator;
use RainLab\Translate\Models\Attribute;
use Rw\Impulsabalears\Models\Article;
use Rw\Impulsabalears\Models\Dynamic;
use Rw\Impulsabalears\Models\Intervention;
use Rw\Impulsabalears\Models\InterventionEvent;
use Rw\Impulsabalears\Models\MediaPost;
use Rw\Impulsabalears\Models\Meeting;
use Rw\Impulsabalears\Models\Serie;
use Rw\Impulsabalears\Models\Session;
use Rw\Impulsabalears\Models\StrategicInitiative;

/**
 * SearchEngine Component
 */
class SearchEngine extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'SearchEngine Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $url = explode('?', $_SERVER['REQUEST_URI']);
        if ($url[0] == '/es/resultados' || $url[0] == '/ca/resultats') {
            $search = Input::get("search");
            for ($i=0;$i<count($url);$i++) {
                if (str_starts_with($url[$i], 'search')) {
                    $search = explode('=', $url[$i])[1];
                }
            }

            if (strlen($search) < 3) {
                throw new \ApplicationException(\Lang::get('rw.impulsabalears::lang.errors.search_length'));
            }

            $results = $this->onSearch($search);

            $this->page['results'] = $results['result'];
            $this->page['search'] = urldecode($search);
            $this->page['locale'] = $results['locale'];
            $this->page['weekDays'] = $results['weekDays'];
            $this->page['months'] = $results['months'];
        }
    }

    public function onSearchWithRedirect()
    {
        $data = post();
        $search = $data['search'];


        if (strlen($search) < 3) {
            throw new \ApplicationException(\Lang::get('rw.impulsabalears::lang.errors.search_length'));
        }

        $locale = Translator::instance()->getLocale();

        if ($locale == 'es') {
            $pageUrl = url(
                'resultados'
            );
        }elseif ($locale == 'ca') {
            $pageUrl = url(
                'resultats'
            );
        }

        $firstChar = substr($pageUrl, strlen($pageUrl) - 1) == '?' ? '&' : '?';
        $pageUrl .= $firstChar . 'search=' . $search;

        return Redirect::to($pageUrl);
    }

    public function onSearch($search)
    {
        $result = [];

        $search = urldecode($search);
        $search = preg_replace('~&([a-z]{1,2})(acute|cedil|circ|grave|lig|orn|ring|slash|th|tilde|uml);~i', '$1', htmlentities($search, ENT_QUOTES, 'UTF-8'));

        //búsqueda en noticias
        $articlesTranslated = Attribute::where('model_type', Article::class)
            ->where('attribute_data', 'like', '%' . $search . '%')
            ->get(['model_id'])->pluck('model_id');

        $articleIds = Article::where(function ($query) use ($search) {
            $query->where('title', 'like', '%'. $search . '%')->orWhere('content', 'like', '%' . $search . '%');
        })->get(['id'])->pluck('id')->merge($articlesTranslated);

        $articles = Article::whereIn('id', $articleIds)->get();


        if (count($articles) > 0) {
            foreach ($articles as $article) {
//                dd($article);
                $item = [
                    'title' => $article->title,
                    'link' => $article->slug,
                    'page' => 'noticia',
                    'content' => $article->subtitle,
                    'created_at' => $article->published_at,
                    'from_es' => 'Notícias',
                    'from_ca' => 'Notícies',
                ];
                $result[] = $item;
            }
        }

        //búsqueda en los medios
        $mediaPostTranslated = Attribute::where('model_type', MediaPost::class)
            ->where('attribute_data', 'like', '%' . $search . '%')
            ->get(['model_id'])->pluck('model_id');

        $mediaPostIds = MediaPost::where(function ($query) use ($search) {
            $query->where('title', 'like', '%'. $search . '%');
        })->get(['id'])->pluck('id')->merge($mediaPostTranslated);

        $mediaPosts = MediaPost::whereIn('id', $mediaPostIds)->get();

        if (count($mediaPosts) > 0) {
            foreach ($mediaPosts as $mediaPost) {
                $item = [
                    'title' => $mediaPost->title,
                    'link' => $mediaPost->link,
                    'created_at' => $mediaPost->published_at,
                    'page' => $mediaPost->classification->name,
                    'from_es' => 'En los medios',
                    'from_ca' => 'En els mitjans',
                ];
                $result[] = $item;
            }
        }

        //búsqueda en las iniciativas
        $initiativeTranslated = Attribute::where('model_type', StrategicInitiative::class)
            ->where('attribute_data', 'like', '%' . $search . '%')
            ->get(['model_id'])->pluck('model_id');

        $initiativeIds = StrategicInitiative::where(function ($query) use ($search) {

            $interventionsTranslated = Attribute::where('model_type', Intervention::class)
                ->where('attribute_data', 'like', '%' . $search . '%')
                ->get(['model_id'])->pluck('model_id');

            $query->where('name', 'like', '%'. $search . '%')
                ->orWhere('description', 'like', '%'. $search . '%')
                ->orWhere('short_description', 'like', '%'. $search . '%')
                ->orWhereHas('featured_interventions', function ($query) use ($search) {
                    $query->where('name', 'like', '%'. $search . '%')
                        ->orWhere('description', 'like', '%'. $search . '%');
                })
                ->orWhereHas('featured_interventions', function ($query) use ($interventionsTranslated) {
                    $query->whereIn('id', $interventionsTranslated);
                })
                ->orWhereHas('interventions', function ($query) use ($search) {
                    $query->where('name', 'like', '%'. $search . '%')
                        ->orWhere('description', 'like', '%'. $search . '%');
                })
                ->orWhereHas('interventions', function ($query) use ($interventionsTranslated) {
                    $query->whereIn('id', $interventionsTranslated);
                })
            ->orderBy('sort_order', 'asc');
        })->get(['id']);

        $initiativeIds = $initiativeIds->pluck('id')->merge($initiativeTranslated);

        $initiatives = StrategicInitiative::whereIn('id', $initiativeIds)->get();

        if (count($initiatives) > 0) {
            foreach ($initiatives as $initiative) {
                $item = [
                    'title' => $initiative->name,
                    'page' => 'iniciativas',
                    'link' => $initiative->slug,
                    'from_es' => 'Iniciativa estratégica',
                    'from_ca' => 'Iniciativa estratègica',
                ];
                $result[] = $item;
            }
        }

        //búsqueda en las eventos
        //meetings
        $meetingTranslated = Attribute::where('model_type', Meeting::class)
            ->where('attribute_data', 'like', '%' . $search . '%')
            ->get(['model_id'])->pluck('model_id');

        $meetingIds = Meeting::where(function ($query) use ($search) {
            $query->where('name', 'like', '%'. $search . '%');
        })->where(function ($query) {
            $query->where('is_list', 1)->orWhere(function ($query) {
                $query->prox();
            });
        })->get(['id'])->pluck('id')->merge($meetingTranslated);

        $meetings = Meeting::whereIn('id', $meetingIds)->get();

        if (count($meetings) > 0) {
            foreach ($meetings as $meeting) {
                if ( strtotime($meeting->date) > strtotime('now')) {
                    $item = [
                        'title' => $meeting->name,
                        'page' => 'calendario',
                        'date' => $meeting->date,
                        'from_es' => 'Calendario de eventos',
                        'from_ca' => "Calendari d'events",
                        'id' => 'm' . $meeting->id,
                    ];
                } else {
                    $year = Carbon::createFromFormat('Y-m-d H:i:s', $meeting->date)->year;
                    $item = [
                        'title' => $meeting->name,
                        'page' => 'meetings',
                        'date' => $meeting->date,
                        'from_es' => 'Meetings',
                        'from_ca' => 'Meetings',
                        'id' => 'tab' . $year
                    ];
                }

                $result[] = $item;
            }
        }
        //interventions
        $interventionTranslated = Attribute::where('model_type', InterventionEvent::class)
            ->where('attribute_data', 'like', '%' . $search . '%')
            ->get(['model_id'])->pluck('model_id');

        $interventionIds = InterventionEvent::where(function ($query) use ($search) {
            $query->where('name', 'like', '%'. $search . '%');
        })->get(['id'])->pluck('id')->merge($interventionTranslated);

        $interventions = InterventionEvent::whereIn('id', $interventionIds)->get();

        if (count($interventions) > 0) {
            foreach ($interventions as $intervention) {
                if ( strtotime($intervention->date) > strtotime('now')) {
                    $item = [
                        'title' => $intervention->name,
                        'page' => 'calendario',
                        'date' => $intervention->date,
                        'from_es' => 'Calendario de eventos',
                        'from_ca' => "Calendari d'events",
                        'id' => 'i' . $intervention->id,
                    ];
                } else {
                    $year = Carbon::createFromFormat('Y-m-d H:i:s', $intervention->date)->year;
                    $item = [
                        'title' => $intervention->name,
                        'page' => 'intervenciones',
                        'date' => $intervention->date,
                        'from_es' => 'Intervenciones',
                        'from_ca' => 'Intervencions',
                        'id' => 'tab' . $year
                    ];
                }

                $result[] = $item;
            }
        }
        //dinamicas
        $dynamicTranslated = Attribute::where('model_type', Serie::class)
            ->where('attribute_data', 'like', '%' . $search . '%')
            ->get(['model_id'])->pluck('model_id');

        $dynamicIds = Serie::where(function ($query) use ($search) {
            $query->where('name', 'like', '%'. $search . '%')
                ->orWhere('number', 'like', '%'. $search . '%');
        })->get(['id'])->pluck('id')->merge($dynamicTranslated);

        $dynamics = Serie::whereIn('id', $dynamicIds)->get();
        if (count($dynamics) > 0) {
            foreach ($dynamics as $dynamic) {
                $sessions = Session::where('serie_id', $dynamic->id)->get();
                foreach ($sessions as $session) {
                    if (strtotime($session->date) > strtotime('now')) {
                        $item = [
                            'title' => $dynamic->name . ' · ' . $session->number,
                            'page' => 'calendario',
                            'date' => $session->date,
                            'from_es' => 'Calendario de eventos',
                            'from_ca' => "Calendari d'events",
                            'id' => 's' . $session->id,
                        ];
                    } else {
                        $item = [
                            'title' => $dynamic->name . ' · ' . $session->number,
                            'page' => $dynamic->dynamic_id == 1 ? 'unidad-estrategia' : 'agora',
                            'date' => $session->date,
                            'from_es' => 'Dinámicas',
                            'from_ca' => 'Dinàmiques',
                        ];
                    }
                }
                $result[] = $item;
            }
        }

        $result = collect($result);

        $locale = Translator::instance()->getLocale();

        $weekDays = array(
            "es" => array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"),
            "ca" => array("Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte", "Diumenge")
        );
        $months = array(
            "es" => array("de enero", "de febrero", "de marzo", "de abril", "de mayo", "de junio", "de julio", "de agosto", "de septiembre", "de octubre", "de noviembre", "de diciembre"),
            "ca" => array("de gener", "de febrer", "de març", "d'abril", "de maig", "de juny", "de juliol", "d'agost", "de setembre", "d'octubre", "de novembre", "de desembre")
        );

        $withSearchInTitle = $result->filter(function ($value, $key) use ($search) {
                return str_contains($value['title'], $search);
        })->sortByDesc(function ($element, $key) {
            if ($element['from_es'] == 'En los medios' || $element['from_es'] == 'Notícias') {
                return ($element['created_at']);
            } elseif (key_exists('date', $element)) {
                return $element['date'];
            }
            return $element['title'];
        });

        $without = $result->filter(function ($value, $key) use ($search) {
            return !str_contains($value['title'], $search);
        })->sortByDesc(function ($element, $key) {
            if ($element['from_es'] == 'En los medios' || $element['from_es'] == 'Notícias') {
                return $element['created_at'];
            } elseif (key_exists('date', $element)) {
                return $element['date'];
            }
            return $element['title'];
        });

        $sortedResult = $withSearchInTitle->merge($without);

        $results = [
            'result' => $sortedResult->values()->all(),
            /*'result' => $result->sortByDesc(function ($element, $key) {
                if ($element['from_es'] == 'En los medios' || $element['from_es'] == 'Notícias') {
                    return $element['created_at'];
                } elseif (key_exists('date', $element)) {
                    return $element['date'];
                }
                return $element['title'];
            })->values()->all(),*/
            'locale' => $locale,
            'weekDays' => $weekDays,
            'months' => $months,
        ];

        return $results;
    }

    /**
     * Helper that makes a URL for a page in the active theme.
     * @param mixed $page Specifies the Cms Page file name.
     * @param array $params Route parameters to consider in the URL.
     * @return string
     */
    public static function url($page, array $params = [])
    {
        /*
         * Reuse existing controller or create a new one,
         * assuming that the method is called not during the front-end
         * request processing.
         */
        $controller = Controller::getController() ?: new Controller;

        return $controller->pageUrl($page, $params, true);
    }
}
