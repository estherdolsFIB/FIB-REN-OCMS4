<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\MeetingxMember;
use Illuminate\Support\Facades\Mail;
use October\Rain\Support\Facades\Flash;
use October\Rain\Support\Facades\Input;
use Rw\Impulsabalears\Models\ContactMail;

use Cms\Classes\ComponentBase;
use Lang;
use ValidationException;
use Validator;

/**
 * MeetingSabadellInfo Component
 */
class MeetingSabadellInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'MeetingSabadellInfo Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;  

        $members = MeetingxMember::where('meeting','2')->get();
  
        $this->page['members'] = $members;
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

        $message = 'Me quiero inscribir en el meeting Innovación turística';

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
            'type' => $type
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
