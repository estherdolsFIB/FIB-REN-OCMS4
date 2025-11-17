<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use October\Rain\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use October\Rain\Support\Facades\Flash;
use Rw\Impulsabalears\Models\ContactMail;
use Rw\Impulsabalears\Models\MailSubject;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Redirect;
use Validator;

/**
 * MailContact Component
 */
class MailContact extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'mailContact Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $subjects = MailSubject::get();

        $this->page['subjects'] = $subjects;
    }

    public function onSend()
    {
        $vars = post();
        if (Input::file('file') != null) {
            $vars['file'] = Input::file('file');
        }
        $rules = [
            'name'        => 'required',
            'surname'     => 'required',
            'company'     => 'required',
            'position'    => 'required',
            'email'       => 'required|email',
            'subject'     => 'required',
            'message'     => 'required',
            'phone'       => 'digits:9',
            'legal'       => 'accepted',
            'file' => 'sometimes|mimes:jpg,bmp,png,gif,jpeg,pdf,docx,odt,txt'
        ];
        
        $messages = [
            'name.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_name'),
            'surname.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_surname'),
            'company.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_company'),
            'position.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_position'),
            'email.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_email'),
            'subject.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_subject'),
            'message.required' => Lang::get('rw.impulsabalears::lang.messages.invalid_message'),
            'phone.digits' => Lang::get('rw.impulsabalears::lang.messages.invalid_phone'),
            'legal.accepted' => Lang::get('rw.impulsabalears::lang.messages.unaccepted_policy'),
            'file.mimes' => Lang::get('rw.impulsabalears::lang.messages.invalid_image')
        ];

        $validation = Validator::make($vars, $rules, $messages);
        if ($validation->fails()) {
            throw new \ValidationException($validation);
        }

        $legal = 0;
        if(post('legal') == 'on') {
            $legal = 1;
        }

        $subject_id = Input::get('subject');
        $type = Input::get('type');
        $name = post('name');
        $email = post('email');

        $contact = new ContactMail([
            'name' => $name,
            'surname' => post('surname'),
            'company' => post('company'),
            'position' => post('position'),
            'email' => $email,
            'message' => post('message'),
            'phone' => post('phone'),
            'subject' => $subject_id,
            'legal' => $legal,
            'type' => $type,
        ]);

        if (!is_null(Input::file('file'))) {
            $contact->file = Input::file('file');
        }

        /*$subject = MailSubject::where('id', $subject_id)->first();*/

        /*if ($subject) {
            $contact->subject = $subject;
            $contact->save();
        }*/

        unset($vars['message']);
        $vars['content'] = post('message');

        /*$contact->save();*/

        Mail::send(
            'rw.impulsabalears::mail.contacto',
            $vars,
            function ($message) use ($name, $email) {
                $message->to(env('MAIL_TO', 'com@impulsabalears.org'));
                $message->from(env('MAIL_FROM_ADDRESS', $email), $name);
                $message->subject(Lang::get('rw.impulsabalears::lang.email.contact_form'));
                if (!is_null(Input::file('file'))) {
                    $message->attach(Input::file('file'),
                    ['as' => Input::file('file')->getClientOriginalName()]);
                }
            }
        );


        Flash::success(Lang::get('rw.impulsabalears::lang.success.mail_sended'));

        $subjects = MailSubject::get();
        $this->page['subjects'] = $subjects;
    }
}
