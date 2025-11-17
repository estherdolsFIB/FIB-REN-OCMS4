<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use October\Rain\Support\Facades\Flash;
use October\Rain\Support\Facades\Input;
use Rw\Impulsabalears\Models\ContactMail;
use Rw\Impulsabalears\Models\InterventionEvent;
use Rw\Impulsabalears\Models\Meeting;
use Rw\Impulsabalears\Models\Session;
use ValidationException;

/**
 * EventsCalendar Component
 */
class EventsCalendar extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'eventsCalendar Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $meetings = Meeting::get();
        $interventions = InterventionEvent::get();
        $sessions = Session::get();

        $events = [];
        foreach ($meetings as $meeting) {
            if (is_null($meeting->date_end)) {
                $event = [
                    'id' => 'm'.$meeting->id,
                    'title' =>  strip_tags($meeting->name),
                    'start' => substr($meeting->date, 0,10),

                ];
            } else {
                $event = [
                    'id' => 'm'.$meeting->id,
                    'title' => strip_tags($meeting->name),
                    'start' => substr($meeting->date, 0,10),
                    'end' => substr($meeting->date_end, 0,10)
                ];
            }
            array_push($events, $event);
        }
        foreach ($interventions as $intervention) {
            if (is_null($intervention->date_end)) {
                $event = [
                    'id' => 'i'.$intervention->id,
                    'title' => strip_tags($intervention->name),
                    'start' => substr($intervention->date, 0,10),

                ];
            } else {
                $event = [
                    'id' => 'i'.$intervention->id,
                    'title' => strip_tags($intervention->name),
                    'start' => substr($intervention->date, 0,10),
                    'end' => substr($intervention->date_end, 0,10)
                ];
            }
            array_push($events, $event);
        }
        foreach ($sessions as $session) {
            if (is_null($session->date_end)) {
                $event = [
                    'id' => 's'.$session->id,
                    'title' => strip_tags($session->serie->name),
                    'start' => substr($session->date, 0,10),

                ];
            } else {
                $event = [
                    'id' => 's'.$session->id,
                    'title' => strip_tags($session->serie->name),
                    'start' => substr($session->date, 0,10),
                    'end' => substr($session->date_end, 0,10)
                ];
            }
            array_push($events, $event);
        }

        $this->page['events'] = json_encode($events);

        $this->page['meetings'] =  $meetings;
        $this->page['interventions'] = $interventions;
        $this->page['sessions'] = $sessions;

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
        $type = Input::get('event_type');
        $id = Input::get('event_id');
        $name = Input::get('name');
        $surnames = Input::get('surnames');
        $company = Input::get('company');
        $position = Input::get('position');
        $email = Input::get('email');
        $phone = Input::get('phone');

        if ($type == 'meeting') {
            $event = Meeting::where('id', $id)->first();
            $message = 'Me quiero inscribir en el meeting ' . $event->name;
        } elseif ($type == 'intervention') {
            $event = InterventionEvent::find($id);
            $message = 'Me quiero inscribir en la intervención ' . $event->name;
        } elseif ($type == 'session') {
            $event = Session::where('id', $id)->first();
            $message = 'Me quiero inscribir en la sessión ' . $event->number . ' de la serie ' . $event->serie->name;
        }

        $data = [
            'name' => $name,
            'surnames' => $surnames,
            'company' => $company,
            'position' => $position,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'politicas' => post('politicas'),
        ];

        $rules = (new ContactMail)->rules;
        $rules['politicas'] = 'required';

        $customMessages = [
            'name.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_name'),
            'surnames.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_surname'),
            'company.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_company'),
            'position.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_position'),
            'email.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_email'),
            'phone.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_phone'),
            'message.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_message'),
            'politicas.required' => Lang::get('rw.impulsabalears::lang.messages.unaccepted_policy')
        ];

        $validator = Validator::make($data, $rules, $customMessages);
        if ($validator->fails()) {
            throw new ValidationException($validator);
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
