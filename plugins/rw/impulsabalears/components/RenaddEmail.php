<?php namespace Rw\ImpulsaBalears\Components;

use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\Mail;
use October\Rain\Support\Facades\Flash;
use Rw\Impulsabalears\Models\RenaddMail;
use Illuminate\Support\Facades\Lang;
use Validator;

/**
 * RenaddEmail Component
 */
class RenaddEmail extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'RenaddEmail Component',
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
            'name'        => 'required',
            'surname'     => 'required',
            'company'     => 'required',
            'position'    => 'required',
            'email'       => 'required|email',
            'text_iniciatives'      => 'required',
            'text_participate'      => 'required',
            'text_interest'         => 'required',
            'is_water'          => 'boolean|nullable',
            'is_energy'         => 'boolean|nullable',
            'is_food'           => 'boolean|nullable',
            'is_materials'      => 'boolean|nullable',
            'is_mobility'       => 'boolean|nullable',
            'is_territory_sea'  => 'boolean|nullable',
            'phone'       => 'digits:9',
            'legal'       => 'accepted'
        ];

        $messages = [
            'name.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_name'),
            'surname.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_surname'),
            'company.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_company'),
            'position.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_position'),
            'email.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_email'),
            'text_iniciatives.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_message'),
            'text_participate.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_message'),
            'text_interest.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_message'),
            'phone.digits' => Lang::get('rw.impulsabalears::lang.messages.invalid_phone'),
            'legal.accepted' => Lang::get('rw.impulsabalears::lang.messages.unaccepted_policy')
        ];

        $validation = Validator::make($vars, $rules, $messages);
        if ($validation->fails()) {
            throw new \ValidationException($validation);
        }

        $legal = 0;
        if(post('legal') == 'on') {
            $legal = 1;
        }

        $name = post('name');
        $email = post('email');

        $contact = new RenaddMail([
            'name' => $name,
            'surnames' => post('surname'),
            'company' => post('company'),
            'position' => post('position'),
            'email' => $email,
            'phone' => post('phone'),
            'text_iniciatives' => post('text_iniciatives'),
            'text_participate' => post('text_participate'),
            'text_interest' => post('text_interest'),
            'is_water' => (post('is_water')==null ? 0 : post('is_water')),
            'is_energy' => (post('is_energy')==null ? 0 : 1),
            'is_food' => (post('is_food')==null ? 0 : 1),
            'is_materials' => (post('is_materials')==null ? 0 : 1),
            'is_mobility' => (post('is_mobility')==null ? 0 : 1),
            'is_territory_sea' => (post('is_territory_sea')==null ? 0 : 1),
            //'legal' => $legal,
        ]);

        $contact->save();

        $subject = 'Nou formulari adhesió Moviment reN';
        Mail::send(
            'rw.impulsabalears::mail.contacto',
            $vars,
            function ($message) use ($name, $email, $subject) {
                $message->to(env('MAIL_TO', 'com@impulsabalears.org'));
                $message->from(env('MAIL_FROM_ADDRESS', $email), $name);
                $message->subject($subject);
            }
        );


       Flash::success(Lang::get('rw.impulsabalears::lang.success.mail_sended'));

    }
}
