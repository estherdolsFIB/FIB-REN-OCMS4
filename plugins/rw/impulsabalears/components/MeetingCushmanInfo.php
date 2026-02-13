<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\MeetingxMember;
use Illuminate\Support\Facades\Mail;
use October\Rain\Support\Facades\Flash;
use October\Rain\Support\Facades\Input;
use Rw\Impulsabalears\Models\ContactMail;
use Rw\Impulsabalears\Models\EventPhoto;

use Cms\Classes\ComponentBase;
use Lang;
use ValidationException;
use Validator;

/**
 * MeetingCushmanInfo Component
 */
class MeetingCushmanInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'MeetingCushmanInfo Component',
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

        $members = MeetingxMember::where('meeting','5')->get();
        $photos = EventPhoto::where('event_id',2)->paginate(9);
  
        $this->page['members'] = $members;
        $this->page['photos'] = $photos;
    }


    public function onPartialPaginationPhotos()
    {

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $page = post('page');

        $members = MeetingxMember::where('meeting','4')->get();
        $photos = EventPhoto::where('event_id',2)->paginate(9);

        $this->page['activeLocale'] = $activeLocale;

        $this->page['members'] = $members;
        $this->page['photos'] = $photos;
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

        $message = 'Me quiero inscribir en el meeting Net Zero & Water-Efficient Hotels. Un nuevo marco estratégico';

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
