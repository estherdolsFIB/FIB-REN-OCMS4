<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\Mail;
use October\Rain\Support\Facades\Flash;
use October\Rain\Support\Facades\Input;
use Rw\Impulsabalears\Models\ContactMail;
use Rw\Impulsabalears\Models\InterventionEvent;
use Rw\Impulsabalears\Models\Meeting;
use Rw\Impulsabalears\Models\Session;
use Lang;
use ValidationException;
use Validator;

/**
 * MeetingsActivities Component
 */
class MeetingsActivities extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'meetingsActivities Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $meetings = Meeting::prox()->orderBy('date')->get();

        $this->page['meetings'] = $meetings;

        $weekDays = array(
            "es" => array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"),
            "ca" => array("Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte", "Diumenge")
        );
        $months = array(
            "es" => array("de enero", "de febrero", "de marzo", "de abril", "de mayo", "de junio", "de julio", "de agosto", "de septiembre", "de octubre", "de noviembre", "de diciembre"),
            "ca" => array("de gener", "de febrer", "de març", "d'abril", "de maig", "de juny", "de juliol", "d'agost", "de setembre", "d'octubre", "de novembre", "de desembre")
        );

        $this->page['weekDays'] = $weekDays;
        $this->page['months'] = $months;
    }

    public function onSend()
    {
        $data = post();

        $type = Input::get('event_type');
        $id = Input::get('event_id');
        $name = Input::get('name');
        $surnames = Input::get('surname');
        $company = Input::get('company');
        $position = Input::get('position');
        $email = Input::get('email');
        $phone = Input::get('phone');

        $rules = [
            'name' => 'required',
            'surname' => 'required',
            'company' => 'required',
            'position' => 'required',
            'phone' => 'required|digits:9',
            'email' => 'required|email',
            'legal' => 'required',
        ];

        $customMessages = [
            'name.required' => Lang::get('rw.impulsabalears::lang.errors.name'),
            'surname.required' => Lang::get('rw.impulsabalears::lang.errors.surname'),
            'company.required' => Lang::get('rw.impulsabalears::lang.errors.company'),
            'position.required' => Lang::get('rw.impulsabalears::lang.errors.position'),
            'phone.required' => Lang::get('rw.impulsabalears::lang.errors.phone'),
            'email.required' => Lang::get('rw.impulsabalears::lang.errors.email'),
            'legal.required' => Lang::get('rw.impulsabalears::lang.errors.legal'),
        ];

        $validation = Validator::make(
            $data,
            $rules,
            $customMessages
        );

        if ($validation->fails()) {
            throw new ValidationException($validation);
        }

        if ($type == 'meeting') {
            $event = Meeting::where('id', $id)->first();
            $message = 'Me quiero inscribir en el meeting '.$event->name;
        } elseif ($type == 'intervention') {
            $event = InterventionEvent::where('id', $id)->first();
            $message = 'Me quiero inscribir en la intervención '.$event->name;
        } elseif ($type == 'session') {
            $event = Session::where('id', $id)->first();
            $message = 'Me quiero inscribir en la sessión '.$event->number.' de la serie '.$event->serie->name;
        }

        $form = new ContactMail();
        $form->name = $name;
        $form->surnames = $surnames;
        $form->company = $company;
        $form->position = $position;
        $form->email = $email;
        $form->phone = $phone;
        $form->subject_id = 11;// otros
        $form->message = $message;
        $form->type = 'eventos';
        $form->save();

        $vars = [
            'name' => $name,
            'surnames' => $surnames,
            'company' => $company,
            'position' => $position,
            'email' => $email,
            'phone' => $phone,
            'subject' => 'Inscripción a evento',
            'content' => $message,
            'type' => $type,
            'event' => $event,
        ];

        Mail::send(
            'rw.impulsabalears::mail.inscripcion',
            $vars,
            function ($message) use ($name, $email) {
                $message->to(env('MAIL_TO', 'com@impulsabalears.org'));
                $message->from(env('MAIL_FROM_ADDRESS', $email), $name);
                $message->subject('Formulario para inscripción a evento');
            }
        );

        Flash::success('Email enviado correctamente!');

    }
}
