<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Exception;
use Flash;
use Lang;
use Request;
use Rw\Impulsabalears\Models\Newsletter;
use ApplicationException;

/**
 * NewslettersLastList Component
 */
class NewslettersLastList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'newslettersLastList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $newsletters = Newsletter::orderBy('published_at', 'desc')->take(2)->get();

        $this->page['newsletters'] = $newsletters;

        $weekDays = array(
            "es" => array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"),
            "ca" => array("Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte", "Diumenge")
        );
        $months = array(
            "es" => array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"),
            "ca" => array("Gener", "Febrer", "Març", "Abril", "Maig", "Juny", "Juliol", "Agost", "Setembre", "Octubre", "Novembre", "Desembre")
        );

        $this->page['weekDays'] = $weekDays;
        $this->page['months'] = $months;
    }

    public function onRegister()
    {
        try {
            $data = post();

            if ($data['email_confirmation'] != $data['email']) {
                throw new ApplicationException(Lang::get('rw.impulsabalears::lang.errors.email_confirmation'));
            }

            $mailchimp = new \MailchimpMarketing\ApiClient();

            $mailchimp->setConfig([
                'apiKey' => env('MAILCHIMP_API_KEY'),
                'server' => env('MAILCHIMP_SERVER_PREFIX')
            ]);

            $listId = env('MAILCHIMP_LIST_ID');

            $tags = [];
            if(!empty($data['is_position'])){
                array_push($tags, 'Posicionamiento competitivo y factores críticos');
            }
            if(!empty($data['is_specialisation'])){
                array_push($tags, 'Especialización productiva y clusterización');
            }
            if(!empty($data['is_dynamics'])){
                array_push($tags, 'Dinámica empresarial');
            }
            if(!empty($data['is_exporter'])){
                array_push($tags, 'Capacidad exportadora');
            }
            if(!empty($data['is_activation'])){
                array_push($tags, 'Activación de palancas estratégicas');
            }
            if(!empty($data['is_events'])){
                array_push($tags, 'Invitaciones e información sobre nuestros eventos');
            }

            $response = $mailchimp->lists->addListMember($listId, [
                "email_address" => $data['email'],
                "status" => "subscribed",
                "merge_fields" => [
                    "FNAME" => $data['name'],
                    "LNAME" => $data['surname']
                ],
                "tags" => $tags
            ]);

            Flash::success(Lang::get('rw.impulsabalears::lang.success.register_newsletter'));
        } catch (Exception $ex) {

            if (Request::ajax()){
                throw $ex;
            } else {
                Flash::error(Lang::get('rw.impulsabalears::lang.errors.newsletter'));
            }
        }
    }
}
