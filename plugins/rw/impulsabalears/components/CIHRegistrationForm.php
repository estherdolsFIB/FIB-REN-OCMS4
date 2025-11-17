<?php namespace Rw\Impulsabalears\Components;
use Cms\Classes\ComponentBase;
use October\Rain\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use October\Rain\Support\Facades\Flash;
use Rw\Impulsabalears\Models\CIHRegistration;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Redirect;
use Validator;


/**
 * CIHRegistration Component
 */
class CIHRegistrationForm extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'CIHRegistration Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onSend()
    {
        $vars = post();
        $rules = [
            'complet_name'              => 'required',
            'educational_institution'   => 'required',
            'degree'                    => 'required',
            'course'                    => 'required',
            'email'                     => 'required|email',
            'phone'                     => 'required|digits:9',
            'rrpp_contact'              => 'nullable',
            'complet_name2'             => 'nullable',
            'educational_institution2'  => 'nullable',
            'degree2'                   => 'nullable',
            'course2'                   => 'nullable',
            'complet_name3'             => 'nullable',
            'educational_institution3'  => 'nullable',
            'degree3'                   => 'nullable',
            'course3'                   => 'nullable',
            'complet_name4'             => 'nullable',
            'educational_institution4'  => 'nullable',
            'degree4'                   => 'nullable',
            'course4'                   => 'nullable',
            'complet_name5'             => 'nullable',
            'educational_institution5'  => 'nullable',
            'degree5'                   => 'nullable',
            'course5'                   => 'nullable',
            'legal'       => 'accepted',
            'bases'       => 'accepted',
            'terceros'    => 'accepted'
        ];
        
        $messages = [
            'complet_name.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_name'),
            'educational_institution.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_educational_institution'),
            'degree.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_degree'),
            'course.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_course'),
            'email.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_email'),
            'phone.digits' => Lang::get('rw.impulsabalears::lang.messages.invalid_phone'),
            'legal.accepted' => Lang::get('rw.impulsabalears::lang.messages.unaccepted_policy'),
            'bases.accepted' => Lang::get('rw.impulsabalears::lang.messages.unaccepted_bases'),
            'terceros.accepted' => Lang::get('rw.impulsabalears::lang.messages.unaccepted_terceros')
        ];

        $validation = Validator::make($vars, $rules, $messages);
        if ($validation->fails()) {
            throw new \ValidationException($validation);
        }

        $legal = 0;
        $bases = 0;
        if(post('legal') == 'on') {
            $legal = 1;
        }

        if(post('bases') =='on'){
            $bases = 1;
        }

        $name = post('name');
        $email = post('email');

        $contact = new CIHRegistration([
            'complet_name' => post('complet_name'),
            'educational_institution' => post('educational_institution'),
            'degree' => post('degree'),
            'course' => post('course'),
            'email' => $email,
            'phone' => post('phone'),
            'rrpp_contact' => post('rrpp_contact'),
            'complet_name2' => post('complet_name2'),
            'educational_institution2' => post('educational_institution2'),
            'degree2' => post('degree2'),
            'course2' => post('course2'),
            'complet_name3' => post('complet_name3'),
            'educational_institution3' => post('educational_institution3'),
            'degree3' => post('degree3'),
            'course3' => post('course3'),
            'complet_name4' => post('complet_name4'),
            'educational_institution4' => post('educational_institution4'),
            'degree4' => post('degree4'),
            'course4' => post('course4'),
            'complet_name5' => post('complet_name5'),
            'educational_institution5' => post('educational_institution5'),
            'degree5' => post('degree5'),
            'course5' => post('course5'),
            //'legal' => $legal,
        ]);

        $contact->save();

        /*$subject = 'Nou formulari adhesió II Circular Innovation Hackathon';
        Mail::send(
            'rw.impulsabalears::mail.contacto',
            $vars,
            function ($message) use ($name, $email, $subject) {
                $message->to(env('MAIL_TO', 'com@impulsabalears.org'));
                $message->from(env('MAIL_FROM_ADDRESS', $email), $name);
                $message->subject($subject); 
            }
        );*/


       Flash::success(Lang::get('rw.impulsabalears::lang.success.mail_sended'));

    }
}
