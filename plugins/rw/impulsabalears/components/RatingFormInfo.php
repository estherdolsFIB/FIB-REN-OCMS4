<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;
use Carbon\Carbon;
use October\Rain\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Rw\Impulsabalears\Models\Cnae;
use Rw\Impulsabalears\Models\RatingIsland;
use Rw\Impulsabalears\Models\RatingUnit;
use Rw\Impulsabalears\Models\RatingForm;
use Rw\Impulsabalears\Models\RatingTemplate;
use Rw\Impulsabalears\Models\RatingRatio;
use Rw\Impulsabalears\Models\RatingMeasure;
use Rw\Impulsabalears\Models\RatingResult;

use Cms\Classes\ComponentBase;

/**
 * RatingForm Component
 */
class RatingFormInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'RatingForm Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $user = Auth::getUser();
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;

        $cnae = Cnae::where('is_rating',1)->orderby('code')->get();

        $islands = RatingIsland::where('id','>',1)->orderby('id')->get();
        $units = RatingUnit::orderby('id')->get();
        $this->page['ratingCNAE'] = $cnae;
        $this->page['ratingIslands'] = $islands;
        $this->page['ratingUnits'] = $units;
       // dd($user["id"]);

       $form = new RatingForm();
       if (!is_null($user)){
            //comprovam si hi ha un formulari iniciat (guardat sense generar resultats)
            $form= RatingForm::where([['user_id', '=' ,$user["id"]],['is_result' ,0]])->orderby('updated_at','desc')->First();
            $templates = RatingTemplate::where('user_id',$user["id"])->orderBy('id','desc')->get();

            $this->page['ratingForm'] = $form;
            $this->page['ratingTemps'] = $templates;
        }
    }


    public function onLoadTemp(){
        $form_id = post("temp")["form_id"];
        $user = Auth::getUser();

        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;

        $cnae = Cnae::where('is_rating',1)->orderby('code')->get();
        $islands = RatingIsland::where('id','>',1)->orderby('id')->get();
        $units = RatingUnit::orderby('id')->get();
        $this->page['ratingCNAE'] = $cnae;
        $this->page['ratingIslands'] = $islands;
        $this->page['ratingUnits'] = $units;

        $form1 = new RatingForm();
        $form = new RatingForm();
        $form1= RatingForm::where('id', $form_id)->First();

        $form1["is_result"] = 0;

        $form = $form1->replicate();
        $form->push();
         //Plantilles de l'usuari
         $templates = RatingTemplate::where('user_id',$user["id"])->orderBy('id','desc')->get();
         //dd($templates);

        $this->page['ratingForm'] = $form;
        //dd($form);
        $this->page['ratingTemps'] = $templates;

        return [
            '#formRating' => $this->renderPartial('Aplicacions/rating/form'),
            '#formTemplates' => $this->renderPartial('Aplicacions/rating/templates')
        ];
    }


    public function onDeleteTemp(){
        $temp_id = post("temp")["id"];
        $user = Auth::getUser();

        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;

        $cnae = Cnae::where('is_rating',1)->orderby('code')->get();
        $islands = RatingIsland::where('id','>',1)->orderby('id')->get();
        $units = RatingUnit::orderby('id')->get();
        $this->page['ratingCNAE'] = $cnae;
        $this->page['ratingIslands'] = $islands;
        $this->page['ratingUnits'] = $units;

        $form = new RatingForm();
        //dd(RatingForm::where('id',$temp_id)->get());
        $res = RatingTemplate::find($temp_id)->delete();

         //Plantilles de l'usuari
         $templates = RatingTemplate::where('user_id',$user["id"])->orderBy('id','desc')->get();
         //dd($templates);

        $this->page['ratingForm'] = $form;
        $this->page['ratingTemps'] = $templates;

        return [
            '#formRating' => $this->renderPartial('Aplicacions/rating/form'),
            '#formTemplates' => $this->renderPartial('Aplicacions/rating/templates')
        ];
    }

    public function onDeleteStartedTemp(){
        $form_id = post("form_id");
        $user = Auth::getUser();

        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;

        $cnae = Cnae::where('is_rating',1)->orderby('code')->get();
        $islands = RatingIsland::where('id','>',1)->orderby('id')->get();
        $units = RatingUnit::orderby('id')->get();
        $this->page['ratingCNAE'] = $cnae;
        $this->page['ratingIslands'] = $islands;
        $this->page['ratingUnits'] = $units;

        $res = RatingForm::find($form_id)->delete();

        $templates = RatingTemplate::where('user_id',$user["id"])->orderBy('id','desc')->get();
        //dd($templates);
        $form = new RatingForm();
        $this->page['ratingForm'] = $form;
        $this->page['ratingTemps'] = $templates;
        return [
            '#formRating' => $this->renderPartial('Aplicacions/rating/form'),
            '#formTemplates' => $this->renderPartial('Aplicacions/rating/templates')
        ];
    }

    public function getInfo () {
        $user = Auth::getUser();
        $values = [
            'cnae_id' => post('cnae_id'),
            'island_id' => post('island_id'),
            'unit_id' => post('unit_id'),
            'year' => 2024,
            'user_id' => $user["id"],
            'treballadors_1' => (post('treballadors_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('treballadors_1'))))),
            'treballadors_2' => (post('treballadors_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('treballadors_2'))))),
            'treballadors_3' => (post('treballadors_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('treballadors_3'))))),
            'treballadors_4' => (post('treballadors_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('treballadors_4'))))),
            'treballadors_5' => (post('treballadors_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('treballadors_5'))))),
            'actiu_no_corr_1' => (post('actiu_no_corr_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_no_corr_1'))))),
            'actiu_no_corr_2' => (post('actiu_no_corr_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_no_corr_2'))))),
            'actiu_no_corr_3' => (post('actiu_no_corr_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_no_corr_3'))))),
            'actiu_no_corr_4' => (post('actiu_no_corr_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_no_corr_4'))))),
            'actiu_no_corr_5' => (post('actiu_no_corr_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_no_corr_5'))))),
            'actiu_corr_1' => (post('actiu_corr_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_corr_1'))))),
            'actiu_corr_2' => (post('actiu_corr_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_corr_2'))))),
            'actiu_corr_3' => (post('actiu_corr_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_corr_3'))))),
            'actiu_corr_4' => (post('actiu_corr_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_corr_4'))))),
            'actiu_corr_5' => (post('actiu_corr_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('actiu_corr_5'))))),
            'deutors_com_1' => (post('deutors_com_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutors_com_1'))))),
            'deutors_com_2' => (post('deutors_com_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutors_com_2'))))),
            'deutors_com_3' => (post('deutors_com_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutors_com_3'))))),
            'deutors_com_4' => (post('deutors_com_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutors_com_4'))))),
            'deutors_com_5' => (post('deutors_com_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutors_com_5'))))),
            'patrimoni_net_1' => (post('patrimoni_net_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('patrimoni_net_1'))))),
            'patrimoni_net_2' => (post('patrimoni_net_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('patrimoni_net_2'))))),
            'patrimoni_net_3' => (post('patrimoni_net_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('patrimoni_net_3'))))),
            'patrimoni_net_4' => (post('patrimoni_net_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('patrimoni_net_4'))))),
            'patrimoni_net_5' => (post('patrimoni_net_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('patrimoni_net_5'))))),
            'passiu_no_corr_1' => (post('passiu_no_corr_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_no_corr_1'))))),
            'passiu_no_corr_2' => (post('passiu_no_corr_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_no_corr_2'))))),
            'passiu_no_corr_3' => (post('passiu_no_corr_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_no_corr_3'))))),
            'passiu_no_corr_4' => (post('passiu_no_corr_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_no_corr_4'))))),
            'passiu_no_corr_5' => (post('passiu_no_corr_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_no_corr_5'))))),
            'deutes_llarg_1' => (post('deutes_llarg_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_1'))))),
            'deutes_llarg_2' => (post('deutes_llarg_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_2'))))),
            'deutes_llarg_3' => (post('deutes_llarg_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_3'))))),
            'deutes_llarg_4' => (post('deutes_llarg_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_4'))))),
            'deutes_llarg_5' => (post('deutes_llarg_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_5'))))),
            'deutes_llarg_emp_1' => (post('deutes_llarg_emp_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_emp_1'))))),
            'deutes_llarg_emp_2' => (post('deutes_llarg_emp_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_emp_2'))))),
            'deutes_llarg_emp_3' => (post('deutes_llarg_emp_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_emp_3'))))),
            'deutes_llarg_emp_4' => (post('deutes_llarg_emp_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_emp_4'))))),
            'deutes_llarg_emp_5' => (post('deutes_llarg_emp_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_llarg_emp_5'))))),
            'passiu_corr_1' => (post('passiu_corr_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_corr_1'))))),
            'passiu_corr_2' => (post('passiu_corr_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_corr_2'))))),
            'passiu_corr_3' => (post('passiu_corr_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_corr_3'))))),
            'passiu_corr_4' => (post('passiu_corr_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_corr_4'))))),
            'passiu_corr_5' => (post('passiu_corr_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('passiu_corr_5'))))),
            'deutes_curt_1' => (post('deutes_curt_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_1'))))),
            'deutes_curt_2' => (post('deutes_curt_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_2'))))),
            'deutes_curt_3' => (post('deutes_curt_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_3'))))),
            'deutes_curt_4' => (post('deutes_curt_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_4'))))),
            'deutes_curt_5' => (post('deutes_curt_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_5'))))),
            'deutes_curt_emp_1' => (post('deutes_curt_emp_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_emp_1'))))),
            'deutes_curt_emp_2' => (post('deutes_curt_emp_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_emp_2'))))),
            'deutes_curt_emp_3' => (post('deutes_curt_emp_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_emp_3'))))),
            'deutes_curt_emp_4' => (post('deutes_curt_emp_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_emp_4'))))),
            'deutes_curt_emp_5' => (post('deutes_curt_emp_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('deutes_curt_emp_5'))))),
            'import_net_1' => (post('import_net_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('import_net_1'))))),
            'import_net_2' => (post('import_net_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('import_net_2'))))),
            'import_net_3' => (post('import_net_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('import_net_3'))))),
            'import_net_4' => (post('import_net_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('import_net_4'))))),
            'import_net_5' => (post('import_net_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('import_net_5'))))),
            'altres_ingresos_1' => (post('altres_ingresos_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('altres_ingresos_1'))))),
            'altres_ingresos_2' => (post('altres_ingresos_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('altres_ingresos_2'))))),
            'altres_ingresos_3' => (post('altres_ingresos_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('altres_ingresos_3'))))),
            'altres_ingresos_4' => (post('altres_ingresos_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('altres_ingresos_4'))))),
            'altres_ingresos_5' => (post('altres_ingresos_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('altres_ingresos_5'))))),
            'despeses_personal_1' => (post('despeses_personal_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_personal_1'))))),
            'despeses_personal_2' => (post('despeses_personal_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_personal_2'))))),
            'despeses_personal_3' => (post('despeses_personal_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_personal_3'))))),
            'despeses_personal_4' => (post('despeses_personal_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_personal_4'))))),
            'despeses_personal_5' => (post('despeses_personal_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_personal_5'))))),
            'amort_immo_1' => (post('amort_immo_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('amort_immo_1'))))),
            'amort_immo_2' => (post('amort_immo_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('amort_immo_2'))))),
            'amort_immo_3' => (post('amort_immo_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('amort_immo_3'))))),
            'amort_immo_4' => (post('amort_immo_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('amort_immo_4'))))),
            'amort_immo_5' => (post('amort_immo_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('amort_immo_5'))))),
            'despeses_finan_1' => (post('despeses_finan_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_finan_1'))))),
            'despeses_finan_2' => (post('despeses_finan_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_finan_2'))))),
            'despeses_finan_3' => (post('despeses_finan_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_finan_3'))))),
            'despeses_finan_4' => (post('despeses_finan_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_finan_4'))))),
            'despeses_finan_5' => (post('despeses_finan_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('despeses_finan_5'))))),
            'res_abans_imp_1' => (post('res_abans_imp_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('res_abans_imp_1'))))),
            'res_abans_imp_2' => (post('res_abans_imp_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('res_abans_imp_2'))))),
            'res_abans_imp_3' => (post('res_abans_imp_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('res_abans_imp_3'))))),
            'res_abans_imp_4' => (post('res_abans_imp_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('res_abans_imp_4'))))),
            'res_abans_imp_5' => (post('res_abans_imp_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('res_abans_imp_5'))))),
            'resultat_exercici_1' => (post('resultat_exercici_1')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('resultat_exercici_1'))))),
            'resultat_exercici_2' => (post('resultat_exercici_2')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('resultat_exercici_2'))))),
            'resultat_exercici_3' => (post('resultat_exercici_3')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('resultat_exercici_3'))))),
            'resultat_exercici_4' => (post('resultat_exercici_4')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('resultat_exercici_4'))))),
            'resultat_exercici_5' => (post('resultat_exercici_5')=="" ? null : floatval(str_replace(',','.',str_replace('.','',post('resultat_exercici_5'))))),
            'is_result' => 0,
            'created_at' => Carbon::now()->toDateTimeString(),
            'updated_at' => Carbon::now()->toDateTimeString()
            //'legal' => $legal,
        ];
        return $values;
    }

    public function onWhiteForm()
    {
        $user = Auth::getUser();
        $form = new RatingForm();

        //Plantilles de l'usuari
        $templates = RatingTemplate::where('user_id',$user["id"])->orderBy('id','desc')->get();
        //dd($templates);

       $this->page['ratingForm'] = $form;
       $this->page['ratingTemps'] = $templates;
       $cnae = Cnae::where('is_rating',1)->orderby('code')->get();

       $islands = RatingIsland::where('id','>',1)->orderby('id')->get();
       $units = RatingUnit::orderby('id')->get();
       $this->page['ratingCNAE'] = $cnae;
       $this->page['ratingIslands'] = $islands;
       $this->page['ratingUnits'] = $units;

       return [
            '#formRating' => $this->renderPartial('Aplicacions/rating/form'),
            '#formTemplates' => $this->renderPartial('Aplicacions/rating/templates')
       ];

    }

    public function onSave()
    {
        $values = $this->getInfo();
        $user = Auth::getUser();
        //($values);

        $form = new RatingForm($values);

        if (post('id')>1) {
            RatingForm::Find(post('id'))->
            update($values);
        }else $form->save();

        $form->fresh();

        $templates = RatingTemplate::where('user_id',$user["id"])->orderBy('id','desc')->get();
        $cnae = Cnae::where('is_rating',1)->orderby('code')->get();

        $islands = RatingIsland::where('id','>',1)->orderby('id')->get();
        $units = RatingUnit::orderby('id')->get();
        $this->page['ratingCNAE'] = $cnae;
        $this->page['ratingIslands'] = $islands;
        $this->page['ratingUnits'] = $units;
       $this->page['ratingTemps'] = $templates;
        //dd($form);
        $this->page['ratingForm'] = $form;
    }

    public function onSubmit() {
        $values = $this->getInfo();
        $values["is_result"]=1;

        $user = Auth::getUser();

        $form = new RatingForm($values);

        $id = "";
        if (post('id')>1) {
            RatingForm::Find(post('id'))->
            update($values);
            $id = post('id');
        }else {
            $form->save();
            $id = RatingForm::where('user_id', $user["id"])->orderBy('id','desc')->select('id')->first();
            $id= $id["id"];
        }

        /** COMPROVAM SI HI HA TÍTOL DE PLANTILLA */
        if (post('template_name')!=""){
            $template = new RatingTemplate();
            $template['form_id'] = $id;
            $template['name'] = post('template_name');
            $template['date'] = Carbon::now()->toDateTimeString();
            $template['user_id'] = $form['user_id'];
            $template->save();
        }
        $this->page['ratingForm'] = $form;
        $res = $this->calculate(RatingForm::where('user_id', $user["id"])->orderBy('id','desc')->first());
    }

    public function calculate($form) {
        $unitat = 1;
        if ($form["unit_id"]==2) $unitat = 1000;
        if ($form["unit_id"]==3) $unitat = 1000000;

        $category_id = Cnae::where('id',$form["cnae_id"])->first();

        $measure= RatingMeasure::where('min_treb','<=',$form["treballadors_1"])->where('max_treb','>=',$form["treballadors_1"])->get();
        $measure_id = $measure[0]["id"];
        if ($form["treballadors_1"]>99999999) $measure_id = 4;

        $total_actiu_1 = $form["actiu_corr_1"] + $form["actiu_no_corr_1"];
        $total_actiu_2 = $form["actiu_corr_2"] + $form["actiu_no_corr_2"];
        $total_actiu_3 = $form["actiu_corr_3"] + $form["actiu_no_corr_3"];
        $total_actiu_4 = $form["actiu_corr_4"] + $form["actiu_no_corr_4"];
        $total_actiu_5 = $form["actiu_corr_5"] + $form["actiu_no_corr_5"];

        //CALCULADORA 1

        $roe_1 = NULL; $roe_2 = NULL; $roe_3 = NULL; $roe_4 = NULL; $roe_5 = NULL;
        if (!is_null($form["res_abans_imp_1"]) && $form["patrimoni_net_1"]!=0)  $roe_1 = $form["res_abans_imp_1"]/$form["patrimoni_net_1"]*100;
        if (!is_null($form["res_abans_imp_2"]) && $form["patrimoni_net_2"]!=0)  $roe_2 = $form["res_abans_imp_2"]/$form["patrimoni_net_2"]*100;
        if (!is_null($form["res_abans_imp_3"]) && $form["patrimoni_net_3"]!=0)  $roe_3 = $form["res_abans_imp_3"]/$form["patrimoni_net_3"]*100;
        if (!is_null($form["res_abans_imp_4"]) && $form["patrimoni_net_4"]!=0)  $roe_4 = $form["res_abans_imp_4"]/$form["patrimoni_net_4"]*100;
        if (!is_null($form["res_abans_imp_5"]) && $form["patrimoni_net_5"]!=0)  $roe_5 = $form["res_abans_imp_5"]/$form["patrimoni_net_5"]*100;

        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 1,
            'year_1' => $roe_1,
            'year_2' => $roe_2,
            'year_3' => $roe_3,
            'year_4' => $roe_4,
            'year_5' => $roe_5];
        $result[]=$result_line;

        //RatingResult::insert($result);
          //  dd($result);
        $palan_financer_1 = NULL; $palan_financer_2 = NULL; $palan_financer_3 = NULL; $palan_financer_4 = NULL; $palan_financer_5 = NULL;
        if(!is_null($form["passiu_corr_1"]) && !is_null($form["patrimoni_net_1"]) && $form["patrimoni_net_1"] !=0 && !is_null($form["res_abans_imp_1"]) && !is_null($form["despeses_finan_1"]) && ($form["res_abans_imp_1"]+$form["despeses_finan_1"])!= 0){
            $palan_financer_1 = ((($form["passiu_corr_1"]+$form["passiu_no_corr_1"]+$form["patrimoni_net_1"])/$form["patrimoni_net_1"])*
                                ($form["res_abans_imp_1"]/($form["res_abans_imp_1"]+$form["despeses_finan_1"])));
        }

        if(!is_null($form["passiu_corr_2"]) && !is_null($form["patrimoni_net_2"]) && $form["patrimoni_net_2"] !=0 && !is_null($form["res_abans_imp_2"]) && !is_null($form["despeses_finan_2"]) && ($form["res_abans_imp_2"]+$form["despeses_finan_2"])!= 0){
            $palan_financer_2 = ((($form["passiu_corr_2"]+$form["passiu_no_corr_2"]+$form["patrimoni_net_2"])/$form["patrimoni_net_2"])*
                                ($form["res_abans_imp_2"]/($form["res_abans_imp_2"]+$form["despeses_finan_2"])));
        }

        if(!is_null($form["passiu_corr_3"]) && !is_null($form["patrimoni_net_3"]) && $form["patrimoni_net_3"] !=0 && !is_null($form["res_abans_imp_3"]) && !is_null($form["despeses_finan_3"]) && ($form["res_abans_imp_3"]+$form["despeses_finan_3"])!= 0){
            $palan_financer_3 = ((($form["passiu_corr_3"]+$form["passiu_no_corr_3"]+$form["patrimoni_net_3"])/$form["patrimoni_net_3"])*
                                ($form["res_abans_imp_3"]/($form["res_abans_imp_3"]+$form["despeses_finan_3"])));
        }

        if(!is_null($form["passiu_corr_4"]) && !is_null($form["patrimoni_net_4"]) && $form["patrimoni_net_4"] !=0 && !is_null($form["res_abans_imp_4"]) && !is_null($form["despeses_finan_4"]) && ($form["res_abans_imp_4"]+$form["despeses_finan_4"])!= 0){
            $palan_financer_4 = ((($form["passiu_corr_4"]+$form["passiu_no_corr_4"]+$form["patrimoni_net_4"])/$form["patrimoni_net_4"])*
                                ($form["res_abans_imp_4"]/($form["res_abans_imp_4"]+$form["despeses_finan_4"])));
        }

        if(!is_null($form["passiu_corr_5"]) && !is_null($form["patrimoni_net_5"]) && $form["patrimoni_net_5"] !=0 && !is_null($form["res_abans_imp_5"]) && !is_null($form["despeses_finan_5"]) && ($form["res_abans_imp_5"]+$form["despeses_finan_5"])!= 0){
            $palan_financer_5 = ((($form["passiu_corr_5"]+$form["passiu_no_corr_5"]+$form["patrimoni_net_5"])/$form["patrimoni_net_5"])*
                                ($form["res_abans_imp_5"]/($form["res_abans_imp_5"]+$form["despeses_finan_5"])));
        }

        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 2,
            'year_1' => $palan_financer_1,
            'year_2' => $palan_financer_2,
            'year_3' => $palan_financer_3,
            'year_4' => $palan_financer_4,
            'year_5' => $palan_financer_5];
        $result[]=$result_line;

        $roa_1 = NULL; $roa_2 = NULL; $roa_3 = NULL; $roa_4 = NULL; $roa_5 = NULL;
        if(!is_null($form["res_abans_imp_1"]) && !is_null($form["despeses_finan_1"]) && $total_actiu_1!=0){
            $roa_1 = (($form["res_abans_imp_1"] + $form["despeses_finan_1"])/$total_actiu_1)*100;
        }
        if(!is_null($form["res_abans_imp_2"]) && !is_null($form["despeses_finan_2"]) && $total_actiu_2!=0){
            $roa_2 = (($form["res_abans_imp_2"] + $form["despeses_finan_2"])/$total_actiu_2)*100;
        }
        if(!is_null($form["res_abans_imp_3"]) && !is_null($form["despeses_finan_3"]) && $total_actiu_3!=0){
            $roa_3 = (($form["res_abans_imp_3"] + $form["despeses_finan_3"])/$total_actiu_3)*100;
        }
        if(!is_null($form["res_abans_imp_4"]) && !is_null($form["despeses_finan_4"]) && $total_actiu_4!=0){
            $roa_4 = (($form["res_abans_imp_4"] + $form["despeses_finan_4"])/$total_actiu_4)*100;
        }
        if(!is_null($form["res_abans_imp_5"]) && !is_null($form["despeses_finan_5"]) && $total_actiu_5!=0){
            $roa_5 = (($form["res_abans_imp_5"] + $form["despeses_finan_5"])/$total_actiu_5)*100;
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 3,
            'year_1' => $roa_1,
            'year_2' => $roa_2,
            'year_3' => $roa_3,
            'year_4' => $roa_4,
            'year_5' => $roa_5];
        $result[]=$result_line;

        $marge_1 = NULL; $marge_2 = NULL; $marge_3 = NULL; $marge_4 = NULL; $marge_5 = NULL;
        if(!is_null($form["res_abans_imp_1"]) && !is_null($form["despeses_finan_1"]) && !is_null($form["import_net_1"]) && !is_null($form["altres_ingresos_1"])
            && ($form["import_net_1"]+$form["altres_ingresos_1"])!=0){
		    $marge_1 = (($form["res_abans_imp_1"] + $form["despeses_finan_1"])/($form["import_net_1"]+$form["altres_ingresos_1"]))*100;
	    }
        if(!is_null($form["res_abans_imp_2"]) && !is_null($form["despeses_finan_2"]) && !is_null($form["import_net_2"]) && !is_null($form["altres_ingresos_2"])
            && ($form["import_net_2"]+$form["altres_ingresos_2"])!=0){
		    $marge_2 = (($form["res_abans_imp_2"] + $form["despeses_finan_2"])/($form["import_net_2"]+$form["altres_ingresos_2"]))*100;
	    }
        if(!is_null($form["res_abans_imp_3"]) && !is_null($form["despeses_finan_3"]) && !is_null($form["import_net_3"]) && !is_null($form["altres_ingresos_3"])
            && ($form["import_net_3"]+$form["altres_ingresos_3"])!=0){
		    $marge_3 = (($form["res_abans_imp_3"] + $form["despeses_finan_3"])/($form["import_net_3"]+$form["altres_ingresos_3"]))*100;
	    }
        if(!is_null($form["res_abans_imp_4"]) && !is_null($form["despeses_finan_4"]) && !is_null($form["import_net_4"]) && !is_null($form["altres_ingresos_4"])
            && ($form["import_net_4"]+$form["altres_ingresos_4"])!=0){
		    $marge_4 = (($form["res_abans_imp_4"] + $form["despeses_finan_4"])/($form["import_net_4"]+$form["altres_ingresos_4"]))*100;
	    }
        if(!is_null($form["res_abans_imp_5"]) && !is_null($form["despeses_finan_5"]) && !is_null($form["import_net_5"]) && !is_null($form["altres_ingresos_5"])
            && ($form["import_net_5"]+$form["altres_ingresos_5"])!=0){
		    $marge_5 = (($form["res_abans_imp_5"] + $form["despeses_finan_5"])/($form["import_net_5"]+$form["altres_ingresos_5"]))*100;
	    }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 4,
            'year_1' => $marge_1,
            'year_2' => $marge_2,
            'year_3' => $marge_3,
            'year_4' => $marge_4,
            'year_5' => $marge_5];
        $result[]=$result_line;

        $rotacio_1 = NULL; $rotacio_2 = NULL; $rotacio_3 = NULL; $rotacio_4 = NULL; $rotacio_5 = NULL;
        if(!is_null($form["import_net_1"]) && !is_null($form["altres_ingresos_1"]) && !is_null($total_actiu_1) && $total_actiu_1 != 0){
            $rotacio_1 = (($form["import_net_1"]+$form["altres_ingresos_1"])/$total_actiu_1);
        }
        if(!is_null($form["import_net_2"]) && !is_null($form["altres_ingresos_2"]) && !is_null($total_actiu_2) && $total_actiu_2 != 0){
            $rotacio_2 = (($form["import_net_2"]+$form["altres_ingresos_2"])/$total_actiu_2);
        }
        if(!is_null($form["import_net_3"]) && !is_null($form["altres_ingresos_3"]) && !is_null($total_actiu_3) && $total_actiu_3 != 0){
            $rotacio_3 = (($form["import_net_3"]+$form["altres_ingresos_3"])/$total_actiu_3);
        }
        if(!is_null($form["import_net_4"]) && !is_null($form["altres_ingresos_4"]) && !is_null($total_actiu_4) && $total_actiu_4 != 0){
            $rotacio_4 = (($form["import_net_4"]+$form["altres_ingresos_4"])/$total_actiu_4);
        }
        if(!is_null($form["import_net_5"]) && !is_null($form["altres_ingresos_5"]) && !is_null($total_actiu_5) && $total_actiu_5 != 0){
            $rotacio_5 = (($form["import_net_5"]+$form["altres_ingresos_5"])/$total_actiu_5);
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 5,
            'year_1' => $rotacio_1,
            'year_2' => $rotacio_2,
            'year_3' => $rotacio_3,
            'year_4' => $rotacio_4,
            'year_5' => $rotacio_5];
        $result[]=$result_line;

        //CALCULADORA 2
        $prod_capital_1 = NULL; $prod_capital_2 = NULL; $prod_capital_3 = NULL; $prod_capital_4 = NULL; $prod_capital_5 = NULL;
        if(!is_null($total_actiu_1) && $total_actiu_1!=0){
            $prod_capital_1 = ($form["res_abans_imp_1"]+$form["despeses_personal_1"]+$form["despeses_finan_1"]+$form["amort_immo_1"])/$total_actiu_1;
        }
        if(!is_null($total_actiu_2) && $total_actiu_2!=0){
            $prod_capital_2 = ($form["res_abans_imp_2"]+$form["despeses_personal_2"]+$form["despeses_finan_2"]+$form["amort_immo_2"])/$total_actiu_2;
        }
        if(!is_null($total_actiu_3) && $total_actiu_3!=0){
            $prod_capital_3 = ($form["res_abans_imp_3"]+$form["despeses_personal_3"]+$form["despeses_finan_3"]+$form["amort_immo_3"])/$total_actiu_3;
        }
        if(!is_null($total_actiu_4) && $total_actiu_4!=0){
            $prod_capital_4 = ($form["res_abans_imp_4"]+$form["despeses_personal_4"]+$form["despeses_finan_4"]+$form["amort_immo_4"])/$total_actiu_4;
        }
        if(!is_null($total_actiu_5) && $total_actiu_5!=0){
            $prod_capital_5 = ($form["res_abans_imp_5"]+$form["despeses_personal_5"]+$form["despeses_finan_5"]+$form["amort_immo_5"])/$total_actiu_5;
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 6,
            'year_1' => $prod_capital_1,
            'year_2' => $prod_capital_2,
            'year_3' => $prod_capital_3,
            'year_4' => $prod_capital_4,
            'year_5' => $prod_capital_5];
        $result[]=$result_line;

	    $cost_financer_mitja_1 = NULL; $cost_financer_mitja_2 = NULL; $cost_financer_mitja_3 = NULL; $cost_financer_mitja_4 = NULL; $cost_financer_mitja_5 = NULL;
        if($form["passiu_corr_1"]+$form["passiu_no_corr_1"]>0){
            $cost_financer_mitja_1 = $form["despeses_finan_1"]/($form["passiu_corr_1"]+$form["passiu_no_corr_1"])*100;
        }
        if($form["passiu_corr_2"]+$form["passiu_no_corr_2"]>0){
            $cost_financer_mitja_2 = $form["despeses_finan_2"]/($form["passiu_corr_2"]+$form["passiu_no_corr_2"])*100;
        }
        if($form["passiu_corr_3"]+$form["passiu_no_corr_3"]>0){
            $cost_financer_mitja_3 = $form["despeses_finan_3"]/($form["passiu_corr_3"]+$form["passiu_no_corr_3"])*100;
        }
        if($form["passiu_corr_4"]+$form["passiu_no_corr_4"]>0){
            $cost_financer_mitja_4 = $form["despeses_finan_4"]/($form["passiu_corr_4"]+$form["passiu_no_corr_4"])*100;
        }
        if($form["passiu_corr_5"]+$form["passiu_no_corr_5"]>0){
            $cost_financer_mitja_5 = $form["despeses_finan_5"]/($form["passiu_corr_5"]+$form["passiu_no_corr_5"])*100;
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 7,
            'year_1' => $cost_financer_mitja_1,
            'year_2' => $cost_financer_mitja_2,
            'year_3' => $cost_financer_mitja_3,
            'year_4' => $cost_financer_mitja_4,
            'year_5' => $cost_financer_mitja_5];
        $result[]=$result_line;

        $productivitat_treball_1 = NULL; $productivitat_treball_2 = NULL; $productivitat_treball_3 = NULL; $productivitat_treball_4 = NULL; $productivitat_treball_5 = NULL;
        if ($form["treballadors_1"] >0) {
            $productivitat_treball_1 = ($form["res_abans_imp_1"] +$form["despeses_personal_1"]+$form["despeses_finan_1"]+$form["amort_immo_1"])*$unitat/$form["treballadors_1"];
        }
        if ($form["treballadors_2"] >0) {
            $productivitat_treball_2 = ($form["res_abans_imp_2"] +$form["despeses_personal_2"]+$form["despeses_finan_2"]+$form["amort_immo_2"])*$unitat/$form["treballadors_2"];
        }
        if ($form["treballadors_3"] >0) {
            $productivitat_treball_3 = ($form["res_abans_imp_3"] +$form["despeses_personal_3"]+$form["despeses_finan_3"]+$form["amort_immo_3"])*$unitat/$form["treballadors_3"];
        }
        if ($form["treballadors_4"] >0) {
            $productivitat_treball_4 = ($form["res_abans_imp_4"] +$form["despeses_personal_4"]+$form["despeses_finan_4"]+$form["amort_immo_4"])*$unitat/$form["treballadors_4"];
        }
        if ($form["treballadors_5"] >0) {
            $productivitat_treball_5= ($form["res_abans_imp_5"] +$form["despeses_personal_5"]+$form["despeses_finan_5"]+$form["amort_immo_5"])*$unitat/$form["treballadors_5"];
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 8,
            'year_1' => $productivitat_treball_1,
            'year_2' => $productivitat_treball_2,
            'year_3' => $productivitat_treball_3,
            'year_4' => $productivitat_treball_4,
            'year_5' => $productivitat_treball_5];
        $result[]=$result_line;

        $costos_laborals_1 = NULL; $costos_laborals_2 = NULL; $costos_laborals_3 = NULL; $costos_laborals_4 = NULL; $costos_laborals_5 = NULL;
        if ($form["treballadors_1"] > 0 && $productivitat_treball_1 != 0 ){
            $costos_laborals_1 = (($form["despeses_personal_1"]*$unitat)/$form["treballadors_1"])/($productivitat_treball_1);
        }
        if ($form["treballadors_2"] > 0 && $productivitat_treball_2 != 0){
            $costos_laborals_2 = (($form["despeses_personal_2"]*$unitat)/$form["treballadors_2"])/($productivitat_treball_2);
        }
        if ($form["treballadors_3"] > 0 && $productivitat_treball_3 != 0){
            $costos_laborals_3 = (($form["despeses_personal_3"]*$unitat)/$form["treballadors_3"])/($productivitat_treball_3);
        }
        if ($form["treballadors_4"] > 0 && $productivitat_treball_4 != 0){
            $costos_laborals_4 = (($form["despeses_personal_4"]*$unitat)/$form["treballadors_4"])/($productivitat_treball_4);
        }
        if ($form["treballadors_5"] > 0 && $productivitat_treball_5 != 0){
            $costos_laborals_5 = (($form["despeses_personal_5"]*$unitat)/$form["treballadors_5"])/($productivitat_treball_5);
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 9,
            'year_1' => $costos_laborals_1,
            'year_2' => $costos_laborals_2,
            'year_3' => $costos_laborals_3,
            'year_4' => $costos_laborals_4,
            'year_5' => $costos_laborals_5];
        $result[]=$result_line;

        $despeses_personal_treballador_1 = NULL; $despeses_personal_treballador_2 = NULL; $despeses_personal_treballador_3 = NULL; $despeses_personal_treballador_4 = NULL; $despeses_personal_treballador_5 = NULL;
        if ($form["treballadors_1"] >0) {
            $despeses_personal_treballador_1 = $form["despeses_personal_1"]*$unitat/$form["treballadors_1"] ;
        }
        if ($form["treballadors_2"] >0) {
            $despeses_personal_treballador_2 = $form["despeses_personal_2"]*$unitat/$form["treballadors_2"] ;
        }
        if ($form["treballadors_3"] >0) {
            $despeses_personal_treballador_3 = $form["despeses_personal_3"]*$unitat/$form["treballadors_3"] ;
        }
        if ($form["treballadors_4"] >0) {
            $despeses_personal_treballador_4 = $form["despeses_personal_4"]*$unitat/$form["treballadors_4"] ;
        }
        if ($form["treballadors_5"] >0) {
            $despeses_personal_treballador_5 = $form["despeses_personal_5"]*$unitat/$form["treballadors_5"] ;
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 10,
            'year_1' => $despeses_personal_treballador_1,
            'year_2' => $despeses_personal_treballador_2,
            'year_3' => $despeses_personal_treballador_3,
            'year_4' => $despeses_personal_treballador_4,
            'year_5' => $despeses_personal_treballador_5];
        $result[]=$result_line;


        //CALCULADORA 3
        $endeutament_1 = NULL; $endeutament_2 = NULL; $endeutament_3 = NULL; $endeutament_4 = NULL; $endeutament_5 = NULL;
        if(!is_null($form["import_net_1"]) && $form["import_net_1"]!=0){
            $endeutament_1 = ($form["passiu_no_corr_1"]+$form["passiu_corr_1"]+$form["patrimoni_net_1"])/$form["patrimoni_net_1"];
        }
        if(!is_null($form["import_net_2"]) && $form["import_net_2"]!=0){
            $endeutament_2 = ($form["passiu_no_corr_2"]+$form["passiu_corr_2"]+$form["patrimoni_net_2"])/$form["patrimoni_net_2"];
        }
        if(!is_null($form["import_net_3"]) && $form["import_net_3"]!=0){
            $endeutament_3 = ($form["passiu_no_corr_3"]+$form["passiu_corr_3"]+$form["patrimoni_net_3"])/$form["patrimoni_net_3"];
        }
        if(!is_null($form["import_net_4"]) && $form["import_net_4"]!=0){
            $endeutament_4 = ($form["passiu_no_corr_4"]+$form["passiu_corr_4"]+$form["patrimoni_net_4"])/$form["patrimoni_net_4"];
        }
        if(!is_null($form["import_net_5"]) && $form["import_net_5"]!=0){
            $endeutament_5 = ($form["passiu_no_corr_5"]+$form["passiu_corr_5"]+$form["patrimoni_net_5"])/$form["patrimoni_net_5"];
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 11,
            'year_1' => $endeutament_1,
            'year_2' => $endeutament_2,
            'year_3' => $endeutament_3,
            'year_4' => $endeutament_4,
            'year_5' => $endeutament_5];
        $result[]=$result_line;


	    $solvencia_1 = NULL; $solvencia_2 = NULL; $solvencia_3 = NULL; $solvencia_4 = NULL; $solvencia_5 = NULL;
        if (!is_null($form["passiu_no_corr_1"]) && !is_null($form["passiu_corr_1"]) && ($form["passiu_corr_1"] + $form["passiu_no_corr_1"])!=0) {
            $solvencia_1 = ($form["actiu_no_corr_1"]+$form["actiu_corr_1"])/($form["passiu_no_corr_1"]+$form["passiu_corr_1"]);
        }
        if (!is_null($form["passiu_no_corr_2"]) && !is_null($form["passiu_corr_2"]) && ($form["passiu_corr_2"] + $form["passiu_no_corr_2"])!=0) {
            $solvencia_2 = ($form["actiu_no_corr_2"]+$form["actiu_corr_2"])/($form["passiu_no_corr_2"]+$form["passiu_corr_2"]);
        }
        if (!is_null($form["passiu_no_corr_3"]) && !is_null($form["passiu_corr_3"]) && ($form["passiu_corr_3"] + $form["passiu_no_corr_3"])!=0) {
            $solvencia_3 = ($form["actiu_no_corr_3"]+$form["actiu_corr_3"])/($form["passiu_no_corr_3"]+$form["passiu_corr_3"]);
        }
        if (!is_null($form["passiu_no_corr_4"]) && !is_null($form["passiu_corr_4"]) && ($form["passiu_corr_4"] + $form["passiu_no_corr_4"])!=0) {
            $solvencia_4 = ($form["actiu_no_corr_4"]+$form["actiu_corr_4"])/($form["passiu_no_corr_4"]+$form["passiu_corr_4"]);
        }
        if (!is_null($form["passiu_no_corr_5"]) && !is_null($form["passiu_corr_5"]) && ($form["passiu_corr_5"] + $form["passiu_no_corr_5"])!=0) {
            $solvencia_5 = ($form["actiu_no_corr_5"]+$form["actiu_corr_5"])/($form["passiu_no_corr_5"]+$form["passiu_corr_5"]);
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 12,
            'year_1' => $solvencia_1,
            'year_2' => $solvencia_2,
            'year_3' => $solvencia_3,
            'year_4' => $solvencia_4,
            'year_5' => $solvencia_5];
        $result[]=$result_line;


	    $liquiditat_1 = NULL; $liquiditat_2 = NULL; $liquiditat_3 = NULL; $liquiditat_4 =NULL; $liquiditat_5 =NULL;
        if (!is_null($form["passiu_corr_1"]) && $form["passiu_corr_1"] != 0) {
            $liquiditat_1 = $form["actiu_corr_1"] / $form["passiu_corr_1"];
        }
        if (!is_null($form["passiu_corr_2"]) && $form["passiu_corr_2"] != 0) {
            $liquiditat_2 = $form["actiu_corr_2"] / $form["passiu_corr_2"];
        }
        if (!is_null($form["passiu_corr_3"]) && $form["passiu_corr_3"] != 0) {
            $liquiditat_3 = $form["actiu_corr_3"] / $form["passiu_corr_3"];
        }
        if (!is_null($form["passiu_corr_4"]) && $form["passiu_corr_4"] != 0) {
            $liquiditat_4 = $form["actiu_corr_4"] / $form["passiu_corr_4"];
        }
        if (!is_null($form["passiu_corr_5"]) && $form["passiu_corr_5"] != 0) {
            $liquiditat_5 = $form["actiu_corr_5"] / $form["passiu_corr_5"];
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 13,
            'year_1' => $liquiditat_1,
            'year_2' => $liquiditat_2,
            'year_3' => $liquiditat_3,
            'year_4' => $liquiditat_4,
            'year_5' => $liquiditat_5];
        $result[]=$result_line;


        $fons_maniobra_1 = NULL; $fons_maniobra_2 = NULL; $fons_maniobra_3 = NULL; $fons_maniobra_4 = NULL; $fons_maniobra_5 = NULL;
        if(!is_null($form["actiu_no_corr_1"]) && $form["actiu_no_corr_1"] != 0) {
            $fons_maniobra_1 = ($form["patrimoni_net_1"]+$form["passiu_no_corr_1"])/$form["actiu_no_corr_1"];
        }
        if(!is_null($form["actiu_no_corr_2"]) && $form["actiu_no_corr_2"] != 0) {
            $fons_maniobra_2 = ($form["patrimoni_net_2"]+$form["passiu_no_corr_2"])/$form["actiu_no_corr_2"];
        }
        if(!is_null($form["actiu_no_corr_3"]) && $form["actiu_no_corr_3"] != 0) {
            $fons_maniobra_3 = ($form["patrimoni_net_3"]+$form["passiu_no_corr_3"])/$form["actiu_no_corr_3"];
        }
        if(!is_null($form["actiu_no_corr_4"]) && $form["actiu_no_corr_4"] != 0) {
            $fons_maniobra_4 = ($form["patrimoni_net_4"]+$form["passiu_no_corr_4"])/$form["actiu_no_corr_4"];
        }
        if(!is_null($form["actiu_no_corr_5"]) && $form["actiu_no_corr_5"] != 0) {
            $fons_maniobra_5 = ($form["patrimoni_net_5"]+$form["passiu_no_corr_5"])/$form["actiu_no_corr_5"];
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 14,
            'year_1' => $fons_maniobra_1,
            'year_2' => $fons_maniobra_2,
            'year_3' => $fons_maniobra_3,
            'year_4' => $fons_maniobra_4,
            'year_5' => $fons_maniobra_5];
        $result[]=$result_line;


        $cobertura_deute_1 = NULL; $cobertura_deute_2 = NULL; $cobertura_deute_3 = NULL; $cobertura_deute_4 = NULL; $cobertura_deute_5 = NULL;
        if (!is_null($form["deutes_llarg_1"]) && !is_null($form["deutes_curt_1"]) && !is_null($form["deutes_llarg_emp_1"]) && !is_null($form["deutes_curt_emp_1"]) && !is_null($form["resultat_exercici_1"]) && !is_null($form["amort_immo_1"]) && ($form["resultat_exercici_1"] + $form["amort_immo_1"])!=0) {
            $cobertura_deute_1 = ($form["deutes_llarg_1"] + $form["deutes_curt_1"] + $form["deutes_llarg_emp_1"] + $form["deutes_curt_emp_1"])/($form["resultat_exercici_1"] + $form["amort_immo_1"]);
        }
        if (!is_null($form["deutes_llarg_2"]) && !is_null($form["deutes_curt_2"]) && !is_null($form["deutes_llarg_emp_2"]) && !is_null($form["deutes_curt_emp_2"]) && !is_null($form["resultat_exercici_2"]) && !is_null($form["amort_immo_2"]) && ($form["resultat_exercici_2"] + $form["amort_immo_2"])!=0) {
            $cobertura_deute_2 = ($form["deutes_llarg_2"] + $form["deutes_curt_2"] + $form["deutes_llarg_emp_2"] + $form["deutes_curt_emp_2"])/($form["resultat_exercici_2"] + $form["amort_immo_2"]);
        }
        if (!is_null($form["deutes_llarg_3"]) && !is_null($form["deutes_curt_3"]) && !is_null($form["deutes_llarg_emp_3"]) && !is_null($form["deutes_curt_emp_3"]) && !is_null($form["resultat_exercici_3"]) && !is_null($form["amort_immo_3"]) && ($form["resultat_exercici_3"] + $form["amort_immo_3"])!=0) {
            $cobertura_deute_3 = ($form["deutes_llarg_3"] + $form["deutes_curt_3"] + $form["deutes_llarg_emp_3"] + $form["deutes_curt_emp_3"])/($form["resultat_exercici_3"] + $form["amort_immo_3"]);
        }
        if (!is_null($form["deutes_llarg_4"]) && !is_null($form["deutes_curt_4"]) && !is_null($form["deutes_llarg_emp_4"]) && !is_null($form["deutes_curt_emp_4"]) && !is_null($form["resultat_exercici_4"]) && !is_null($form["amort_immo_4"]) && ($form["resultat_exercici_4"] + $form["amort_immo_4"])!=0) {
            $cobertura_deute_4 = ($form["deutes_llarg_4"] + $form["deutes_curt_4"] + $form["deutes_llarg_emp_4"] + $form["deutes_curt_emp_4"])/($form["resultat_exercici_4"] + $form["amort_immo_4"]);
        }
        if (!is_null($form["deutes_llarg_5"]) && !is_null($form["deutes_curt_5"]) && !is_null($form["deutes_llarg_emp_5"]) && !is_null($form["deutes_curt_emp_5"]) && !is_null($form["resultat_exercici_5"]) && !is_null($form["amort_immo_5"]) && ($form["resultat_exercici_5"] + $form["amort_immo_5"])!=0) {
            $cobertura_deute_5 = ($form["deutes_llarg_5"] + $form["deutes_curt_5"] + $form["deutes_llarg_emp_5"] + $form["deutes_curt_emp_5"])/($form["resultat_exercici_5"] + $form["amort_immo_5"]);
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 15,
            'year_1' => $cobertura_deute_1,
            'year_2' => $cobertura_deute_2,
            'year_3' => $cobertura_deute_3,
            'year_4' => $cobertura_deute_4,
            'year_5' => $cobertura_deute_5];
        $result[]=$result_line;


        $cobrament_1 = NULL; $cobrament_2 = NULL; $cobrament_3 = NULL; $cobrament_4 = NULL; $cobrament_5 = NULL;
        if (!is_null($form["deutors_com_1"]) && !is_null($form["import_net_1"]) && !is_null($form["altres_ingresos_1"]) && ($form["import_net_1"] + $form["altres_ingresos_1"])!=0){
            $cobrament_1 = ($form["deutors_com_1"]/($form["import_net_1"] + $form["altres_ingresos_1"]))*360;
        }
        if (!is_null($form["deutors_com_2"]) && !is_null($form["import_net_2"]) && !is_null($form["altres_ingresos_2"]) && ($form["import_net_2"] + $form["altres_ingresos_2"])!=0){
            $cobrament_2 = ($form["deutors_com_2"]/($form["import_net_2"] + $form["altres_ingresos_2"]))*360;
        }
        if (!is_null($form["deutors_com_3"]) && !is_null($form["import_net_3"]) && !is_null($form["altres_ingresos_3"]) && ($form["import_net_3"] + $form["altres_ingresos_3"])!=0){
            $cobrament_3 = ($form["deutors_com_3"]/($form["import_net_3"] + $form["altres_ingresos_3"]))*360;
        }
        if (!is_null($form["deutors_com_4"]) && !is_null($form["import_net_4"]) && !is_null($form["altres_ingresos_4"]) && ($form["import_net_4"] + $form["altres_ingresos_4"])!=0){
            $cobrament_4 = ($form["deutors_com_4"]/($form["import_net_4"] + $form["altres_ingresos_4"]))*360;
        }
        if (!is_null($form["deutors_com_5"]) && !is_null($form["import_net_5"]) && !is_null($form["altres_ingresos_5"]) && ($form["import_net_5"] + $form["altres_ingresos_5"])!=0){
            $cobrament_5 = ($form["deutors_com_5"]/($form["import_net_5"] + $form["altres_ingresos_5"]))*360;
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 16,
            'year_1' => $cobrament_1,
            'year_2' => $cobrament_2,
            'year_3' => $cobrament_3,
            'year_4' => $cobrament_4,
            'year_5' => $cobrament_5];
        $result[]=$result_line;


        $autonomia_financera_1 = NULL; $autonomia_financera_2 = NULL; $autonomia_financera_3 = NULL; $autonomia_financera_4 = NULL; $autonomia_financera_5 = NULL;
        if(!is_null($form["patrimoni_net_1"]) && !is_null($form["passiu_corr_1"]) && !is_null($form["passiu_no_corr_1"]) && ($form["patrimoni_net_1"] + $form["passiu_corr_1"] + $form["passiu_no_corr_1"])!=0) {
            $autonomia_financera_1 = $form["patrimoni_net_1"]/($form["patrimoni_net_1"]+$form["passiu_corr_1"]+$form["passiu_no_corr_1"])*100;
        }
        if(!is_null($form["patrimoni_net_2"]) && !is_null($form["passiu_corr_2"]) && !is_null($form["passiu_no_corr_2"]) && ($form["patrimoni_net_2"] + $form["passiu_corr_2"] + $form["passiu_no_corr_2"])!=0) {
            $autonomia_financera_2 = $form["patrimoni_net_2"]/($form["patrimoni_net_2"]+$form["passiu_corr_2"]+$form["passiu_no_corr_2"])*100;
        }
        if(!is_null($form["patrimoni_net_3"]) && !is_null($form["passiu_corr_3"]) && !is_null($form["passiu_no_corr_3"]) && ($form["patrimoni_net_3"] + $form["passiu_corr_3"] + $form["passiu_no_corr_3"])!=0) {
            $autonomia_financera_3 = $form["patrimoni_net_3"]/($form["patrimoni_net_3"]+$form["passiu_corr_3"]+$form["passiu_no_corr_3"])*100;
        }
        if(!is_null($form["patrimoni_net_4"]) && !is_null($form["passiu_corr_4"]) && !is_null($form["passiu_no_corr_4"]) && ($form["patrimoni_net_4"] + $form["passiu_corr_4"] + $form["passiu_no_corr_4"])!=0) {
            $autonomia_financera_4 = $form["patrimoni_net_4"]/($form["patrimoni_net_4"]+$form["passiu_corr_4"]+$form["passiu_no_corr_4"])*100;
        }
        if(!is_null($form["patrimoni_net_5"]) && !is_null($form["passiu_corr_5"]) && !is_null($form["passiu_no_corr_5"]) && ($form["patrimoni_net_5"] + $form["passiu_corr_5"] + $form["passiu_no_corr_5"])!=0) {
            $autonomia_financera_5 = $form["patrimoni_net_5"]/($form["patrimoni_net_5"]+$form["passiu_corr_5"]+$form["passiu_no_corr_5"])*100;
        }
        $result_line = new RatingResult();
        $result_line = [
            'form_id' => $form["id"],
            'user_id' => $form["user_id"],
            'category_id' => $category_id["category_id"],
            'island_id' => $form["island_id"],
            'measure_id' => $measure_id,
            'ratio_id' => 17,
            'year_1' => $autonomia_financera_1,
            'year_2' => $autonomia_financera_2,
            'year_3' => $autonomia_financera_3,
            'year_4' => $autonomia_financera_4,
            'year_5' => $autonomia_financera_5];
        $result[]=$result_line;

        RatingResult::insert($result);
        Session::put('rating_formid',$form["id"]);
    }
}
