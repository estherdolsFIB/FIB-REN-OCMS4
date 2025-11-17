<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Illuminate\Support\Facades\Input;
use Rw\Impulsabalears\Models\EmpresaS1Sector;
use Rw\Impulsabalears\Models\Empresas2Ranking;
use Rw\Impulsabalears\Models\Empresas2Rate;
use Response;

class EmpresaDinamicaInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'EmpresaDinamicaInfo Component',
            'description' => 'Genera datos para el gráfico de empresas dinámicas'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
{
        $translator = Translator::instance();
        $this->page['activeLocale'] = $translator->getLocale();
    $this->page['rates'] = Empresas2Rate::all();
}


    public function onGetRankings()
    {
        \Log::info('onGetRankings ejecutado');
        $translator = Translator::instance();
        $this->page['activeLocale'] = $translator->getLocale();
        $rateId = post('rate_id');
        \Log::info('Rate ID recibido: ' . $rateId);
    
        try {
           $result = Empresas2Ranking::with('clasification')
                    ->where('rate_id', $rateId)
                    ->get()
                    ->map(function ($item) {
                        return [
                            'name' => $item->clasification->name,
                            'color' => $item->clasification->color,
                            'emp_micro' => $item->emp_micro,
                            'emp_resta' => $item->emp_resta,
                            'tasa_micro' => $item->tasa_micro,
                            'tasa_resta' => $item->tasa_resta,
                        ];
                    });
            //dd($result);
            \Log::info('Consulta completada correctamente');
    
            return Response::json($result);
        } catch (\Exception $e) {
            \Log::error('Error en onGetRankings: ' . $e->getMessage());
            return Response::make('Error interno: ' . $e->getMessage(), 500);
        }
    }
    
}
