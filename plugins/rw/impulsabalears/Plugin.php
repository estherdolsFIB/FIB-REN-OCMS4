<?php namespace Rw\Impulsabalears;

use Alxy\Captcha\Components\Captcha;
use BackendMenu;
use Cms\Classes\CmsController;
use Exception;
use Flash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Lang;
use RainLab\User\Controllers\UserGroups;
use RainLab\User\Controllers\Users;
use RainLab\User\Models\User;
use Rw\Impulsabalears\Components\AccordionFunciones;
use Rw\Impulsabalears\Components\AccordionGobernanza;
use Rw\Impulsabalears\Components\Account;
use Rw\Impulsabalears\Components\AgoraList;
use Rw\ImpulsaBalears\Components\AlertSystem;
use Rw\Impulsabalears\Components\ApplicationDetails;
use Rw\Impulsabalears\Components\ApplicationList;
use Rw\Impulsabalears\Components\ArticlesList;
use Rw\Impulsabalears\Components\BannerHome;
use Rw\Impulsabalears\Components\CardsHome;
use Rw\Impulsabalears\Components\CategoriesHome;
use Rw\Impulsabalears\Components\ColoresCorporativosList;
use Rw\Impulsabalears\Components\ContentList;
use Rw\Impulsabalears\Components\DynamicsActivities;
use Rw\Impulsabalears\Components\EventsCalendar;
use Rw\Impulsabalears\Components\FocusAppDetails;
use Rw\Impulsabalears\Components\FocusAppList;
use Rw\Impulsabalears\Components\ImagenesCorporativasList;
use Rw\Impulsabalears\Components\InitiativesInfo;
use Rw\Impulsabalears\Components\InitiativesUs;
use Rw\Impulsabalears\Components\InstitutionalDocList;
use Rw\Impulsabalears\Components\InterestsHome;
use Rw\Impulsabalears\Components\InterventionsActivities;
use Rw\Impulsabalears\Components\InterventionsList;
use Rw\Impulsabalears\Components\InterviewsList;
use Rw\Impulsabalears\Components\LogosCorporativosList;
use Rw\Impulsabalears\Components\MailContact;
use Rw\Impulsabalears\Components\MediaFilter;
use Rw\Impulsabalears\Components\MediosList;
use Rw\Impulsabalears\Components\MeetingsActivities;
use Rw\Impulsabalears\Components\MeetingsList;
use Rw\Impulsabalears\Components\MemoriesList;
use Rw\Impulsabalears\Components\MentionsList;
use Rw\Impulsabalears\Components\NewslettersLastList;
use Rw\Impulsabalears\Components\NewslettersList;
use Rw\Impulsabalears\Components\NoticiasDetails;
use Rw\Impulsabalears\Components\NoticiasHomeList;
use Rw\Impulsabalears\Components\NoticiasList;
use Rw\Impulsabalears\Components\NoticiasMiniList;
use Rw\Impulsabalears\Components\PatronosInfo;
use Rw\Impulsabalears\Components\ProgramsUs;
use Rw\Impulsabalears\Components\PublicationDetails;
use Rw\Impulsabalears\Components\PublicationList;
use Rw\Impulsabalears\Components\QuotesUs;
use Rw\Impulsabalears\Components\ResetPassword;
use Rw\Impulsabalears\Components\SearchEngine;
use Rw\Impulsabalears\Components\SerimpulsoInfo;
use Rw\Impulsabalears\Components\Session;
use Rw\Impulsabalears\Components\SliderHome;
use Rw\Impulsabalears\Components\StaticTexts;
use Rw\Impulsabalears\Components\TabsUs;
use Rw\Impulsabalears\Components\UnidadEstrategiaList;
use Rw\Impulsabalears\Components\VideosCorporativosList;
use Rw\Impulsabalears\Components\EscaparateCases;
use Rw\Impulsabalears\Components\EscaparateCasesList;
use Rw\Impulsabalears\Components\EscaparateHomeList;
use Rw\Impulsabalears\Components\RenCaseEmail;
use Rw\Impulsabalears\Components\RenaddEmail;
use Rw\Impulsabalears\Components\RenPinballDetails;
use Rw\Impulsabalears\Components\NoticiasRenList;
use Rw\Impulsabalears\Components\CircularApaList;
use Rw\Impulsabalears\Components\CircularLAList;
use Rw\Impulsabalears\Components\CircularSubscribers;
use Rw\Impulsabalears\Components\CIHRegistrationForm;
use Rw\Impulsabalears\Components\VoicesList;
use Rw\Impulsabalears\Components\VoiceDetail;
use Rw\Impulsabalears\Components\VoicesHomeList;
use Rw\Impulsabalears\Components\IcgResultsInfo;
use Rw\Impulsabalears\Components\IcgsResultsInfo;
use Rw\Impulsabalears\Components\IcgRankingInfo;
use Rw\Impulsabalears\Components\IcgRadarInfo;
use Rw\Impulsabalears\Components\IcgCompletInfo;
use Rw\Impulsabalears\Components\TalentDetails;
use Rw\Impulsabalears\Components\RatingFormInfo;
use Rw\Impulsabalears\Components\RatingResultInfo;
use Rw\Impulsabalears\Components\MeetingXInfo;
use Rw\Impulsabalears\Components\MeetingSabadellInfo;
use Rw\Impulsabalears\Components\MeetingSabadell2025Info;
use Rw\Impulsabalears\Components\MeetingCushmanInfo;
use Rw\Impulsabalears\Components\ICMInfo;
use Rw\Impulsabalears\Components\EsgInfo;
use Rw\Impulsabalears\Components\IdtInfo;
use Rw\Impulsabalears\Components\IdtRadarInfo;
use Rw\Impulsabalears\Components\EmpresaGestionInfo;
use Rw\Impulsabalears\Components\EmpresaEstructuraInfo;
use Rw\Impulsabalears\Components\EmpresaDinamicaInfo;
use Rw\Impulsabalears\Components\EspecializacionResultatsInfo;
use Rw\Impulsabalears\Components\EspecializacionComparadorInfo;
use Rw\Impulsabalears\Components\EspecializacionIntraregionalInfo;
use Rw\Impulsabalears\Components\EspecializacionInterregionalInfo;
use Rw\Impulsabalears\Components\Focus4Info;
use Rw\Impulsabalears\Components\CIHHackathonInfo;
use Rw\Impulsabalears\Components\CIHHackathonDetail;
use Rw\Impulsabalears\Components\Registration;
use Rw\Impulsabalears\Models\Aplication;
use Rw\Impulsabalears\Models\FocusApp;
use Rw\Impulsabalears\Models\ImpulseCompany;
use Rw\Impulsabalears\Models\Profile;
use Rw\Impulsabalears\Models\Article;
use Rw\Impulsabalears\Models\Publication;
use Rw\Impulsabalears\Models\StrategicInitiative;
use System\Classes\PluginBase;
use Rw\Impulsabalears\Components\InitiativesHome;
use Rw\Impulsabalears\Models\NewInitiatives;

class Plugin extends PluginBase
{
    public function registerComponents()
    {
        return [
            MailContact::class => 'MailContact',
            SerimpulsoInfo::class => 'SerImpulsoInfo',
            StaticTexts::class => 'StaticTexts',
            SliderHome::class => 'SliderHome',
            BannerHome::class => 'BannerHome',
            CategoriesHome::class => 'CategoriesHome',
            CardsHome::class => 'CardsHome',
            InterestsHome::class => 'InterestsHome',
            QuotesUs::class => 'QuotesUs',
            InitiativesUs::class => 'InitiativesUs',
            TabsUs::class => 'TabsUs',
            ProgramsUs::class => 'ProgramsUs',
            AccordionGobernanza::class => 'AccordionGobernanza',
            AccordionFunciones::class => 'AccordionFunciones',
            PatronosInfo::class => 'PatronosInfo',
            MeetingsActivities::class => 'MeetingsActivities',
            InterventionsActivities::class => 'InterventionsActivities',
            DynamicsActivities::class => 'DynamicsActivities',
            MeetingsList::class => 'MeetingsList',
            NoticiasMiniList::class => 'NoticiasMiniList',
            NewslettersLastList::class => 'NewslettersLastList',
            NoticiasList::class => 'NoticiasList',
            NoticiasHomeList::class => 'NoticiasHomeList',
            LogosCorporativosList::class => 'LogosCorporativosList',
            ColoresCorporativosList::class => 'ColoresCorporativosList',
            ImagenesCorporativasList::class => 'ImagenesCorporativasList',
            MediosList::class => 'MediosList',
            ArticlesList::class => 'ArticlesList',
            MentionsList::class => 'MentionsList',
            InterviewsList::class => 'InterviewsList',
            InterventionsList::class => 'InterventionsList',
            VideosCorporativosList::class => 'VideosCorporativosList',
            MemoriesList::class => 'MemoriesList',
            InitiativesInfo::class => 'InitiativesInfo',
            UnidadEstrategiaList::class => 'UnidadEstrategiaList',
            AgoraList::class => 'AgoraList',
            NewslettersList::class => 'NewslettersList',
            EventsCalendar::class => 'EventsCalendar',
            NoticiasDetails::class => 'NoticiasDetails',
            MediaFilter::class => 'MediaFilter',
            Account::class => 'account',
            ResetPassword::class => 'resetPassword',
            Session::class => 'session',
            SearchEngine::class => 'SearchEngine',
            Captcha::class => 'Captcha',
            ContentList::class => 'ContentList',
            ApplicationDetails::class => 'ApplicationDetails',
            InstitutionalDocList::class => 'InstitutionalDocList',
            ApplicationList::class => 'ApplicationList',
            AlertSystem::class => 'AlertSystem',
            PublicationList::class => 'PublicationList',
            PublicationDetails::class => 'PublicationDetails',
            FocusAppList::class => 'FocusAppList',
            FocusAppDetails::class => 'FocusAppDetails',
            EscaparateCases::class => 'EscaparateCases',
            EscaparateCasesList::class => 'EscaparateCasesList',
            EscaparateHomeList::class => 'EscaparateHomeList',
            RenCaseEmail::class => 'RencaseEmail',
            RenaddEmail::class => 'RenaddEmail',
            RenPinballDetails::class => 'RenPinballDetails',
            NoticiasRenList::class => 'NoticiasRenList',
            CircularApaList::class => 'CircularApaList',
            CircularLAList::class => 'CircularLAList',
            CircularSubscribers::class => 'CircularSubscribers',
            CIHRegistrationForm::class => 'CIHRegistrationForm',
            VoicesList::class => 'VoicesList',
            VoiceDetail::class => 'VoiceDetail',
            VoicesHomeList::class => 'VoicesHomeList',
            IcgResultsInfo::class => 'IcgResultsInfo',
            IcgsResultsInfo::class => 'IcgsResultsInfo',
            IcgRankingInfo::class => 'IcgRankingInfo',
            IcgRadarInfo::class => 'IcgRadarInfo',
            IcgCompletInfo::class => 'IcgCompletInfo',
            TalentDetails::class => 'TalentDetails',
            RatingFormInfo::class => 'RatingFormInfo',
            RatingResultInfo::class => 'RatingResultInfo',
            MeetingXInfo::class => 'MeetingXInfo',
            MeetingSabadellInfo::class => 'MeetingSabadellInfo',
            MeetingSabadell2025Info::class => 'MeetingSabadell2025Info',
            MeetingCushmanInfo::class => 'MeetingCushmanInfo',
            ICMInfo::class => 'ICMInfo',
            EsgInfo::class => 'EsgInfo',
            IdtInfo::class => 'IdtInfo',
            IdtRadarInfo::class => 'IdtRadarInfo',
            EmpresaGestionInfo::class => 'EmpresaGestionInfo',
            EspecializacionResultatsInfo::class => 'EspecializacionResultatsInfo',
            Focus4Info::class => 'focus4Info',
            EspecializacionComparadorInfo::class => 'EspecializacionComparadorInfo',
            EspecializacionIntraregionalInfo::class => 'EspecializacionIntraregionalInfo',
            EspecializacionInterregionalInfo::class => 'EspecializacionInterregionalInfo',
            EmpresaEstructuraInfo::class => 'EmpresaEstructuraInfo',
            EmpresaDinamicaInfo::class => 'EmpresaDinamicaInfo',
            CIHHackathonInfo::class => 'CIHHackathonInfo',
            CIHHackathonDetail::class => 'CIHHackathonDetail',
            Registration::class => 'CustomRegistration',
            InitiativesHome::class => 'InitiativesHome',
        ];
    }

    public function registerSettings()
    {
    }

    public function registerMailTemplates()
    {
        return [
            'rw.impulsabalears::mail.reset_passwdes',
            'rw.impulsabalears::mail.reset_passwdca',
        ];
    }

    public function registerMailPartials()
    {
        return [
            'rw-impulsabalears-header' => 'rw.impulsabalears::mail.partials.header',
        ];
    }

    public function boot()
    {
        Schema::defaultStringLength(191);

        $this->extendRainlabUser();

        \Event::listen('cms.sitePicker.overrideParam', function($page, $params, $currentSite, $proposedSite) {
            if ($page->baseFileName == 'noticia') {
                return Article::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }

            if ($page->baseFileName == 'iniciativas') {
                return NewInitiatives::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }

            if ($page->baseFileName == 'patronos') {
                return ImpulseCompany::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }

            if ($page->baseFileName == 'aplicacion') {
                return Aplication::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }

            if ($page->baseFileName == 'focus') {
                return FocusApp::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }

            if ($page->baseFileName == 'publicacion') {
                return Publication::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }
        });

        \Event::listen('cms.sitePicker.overrideParams', function($page, $params, $currentSite, $proposedSite) {
            if ($page->baseFileName == 'noticia') {
                return Article::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }

            if ($page->baseFileName == 'publicacion') {
                return Publication::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }

            if ($page->baseFileName == 'iniciativas') {
                return NewInitiatives::translateParams($params, $currentSite->hard_locale, $proposedSite->hard_locale);
            }
        });
    }

    private function extendRainlabUser()
    {
        User::extend(function ($user) {
            $user->hasOne['profile'] = Profile::class;

            $user->bindEvent('model.beforeUpdate', function () use ($user) {
                $tags = [];
                $data = post();
                if (!empty($data['User']['profile']['is_position'])) {
                    array_push($tags, 'Posicionamiento competitivo y factores críticos');
                }
                if (!empty($data['User']['profile']['is_specialisation'])) {
                    array_push($tags, 'Especialización productiva y clusterización');
                }
                if (!empty($data['User']['profile']['is_dynamics'])) {
                    array_push($tags, 'Dinámica empresarial');
                }
                if (!empty($data['User']['profile']['is_exporter'])) {
                    array_push($tags, 'Capacidad exportadora');
                }
                if (!empty($data['User']['profile']['is_activation'])) {
                    array_push($tags, 'Activación de palancas estratégicas');
                }
                if (!empty($data['User']['profile']['is_events'])) {
                    array_push($tags, 'Invitaciones e información sobre nuestros eventos');
                }

                $mailchimp = new \MailchimpMarketing\ApiClient();

                $mailchimp->setConfig([
                    'apiKey' => env('MAILCHIMP_API_KEY'),
                    'server' => env('MAILCHIMP_SERVER_PREFIX')
                ]);

                $listId = env('MAILCHIMP_LIST_ID');
                $subscriberHash = md5(strtolower($user->email));

                $mailchimp->lists->setListMember($listId, $subscriberHash, [
                    "email_address" => $user->email,
                    "status_if_new" => $user->is_activated ? "subscribed" : "pending",
                    "language" => $user->profile ? ($user->profile->language === 'ca' ? 'ca' : 'es_ES') : 'es_ES',
                    "merge_fields" => [
                        "FNAME" => $user->first_name,
                        "LNAME" => $user->last_name
                    ],
                    "tags" => $tags,
                ]);

                if ($tags == [] && $user->profile && ($user->profile->is_newsletter || $user->profile->is_position || $user->profile->is_specialisation || $user->profile->is_dynamics || $user->profile->is_exporter || $user->profile->is_activation || $user->profile->is_events)) {
                    // actualizar las tags
                    $tags = [
                        [
                            "name" => "Posicionamiento competitivo y factores críticos",
                            "status" => "inactive"
                        ],
                        [
                            "name" => "Especialización productiva y clusterización",
                            "status" => "inactive"
                        ],
                        [
                            "name" => "Dinámica empresarial",
                            "status" => "inactive"
                        ],
                        [
                            "name" => "Capacidad exportadora",
                            "status" => "inactive"
                        ],
                        [
                            "name" => "Activación de palancas estratégicas",
                            "status" => "inactive"
                        ],
                        [
                            "name" => "Invitaciones e información sobre nuestros eventos",
                            "status" => "inactive"
                        ],
                    ];

                    $mailchimp->lists->updateListMemberTags($listId, $subscriberHash, [
                        "tags" => $tags,
                    ]);
                }
            });

            $user->bindEvent('model.afterSave', function () use ($user) {
                $tags = [];
                if ($user->profile) {
                    if(isset($user->profile->is_position) && !empty($user->profile->is_position)) {
                        array_push($tags, 'Posicionamiento competitivo y factores críticos');
                    }
                    if(isset($user->profile->is_specialisation) && !empty($user->profile->is_specialisation)) {
                        array_push($tags, 'Especialización productiva y clusterización');
                    }
                    if(isset($user->profile->is_dynamics) && !empty($user->profile->is_dynamics)) {
                        array_push($tags, 'Dinámica empresarial');
                    }
                    if(isset($user->profile->is_exporter) && !empty($user->profile->is_exporter)) {
                        array_push($tags, 'Capacidad exportadora');
                    }
                    if(isset($user->profile->is_activation) && !empty($user->profile->is_activation)) {
                        array_push($tags, 'Activación de palancas estratégicas');
                    }
                    if(isset($user->profile->is_events) && !empty($user->profile->is_events)) {
                        array_push($tags, 'Invitaciones e información sobre nuestros eventos');
                    }
                }

                if ($tags != []) {
                    try {
                        $mailchimp = new \MailchimpMarketing\ApiClient();

                        $mailchimp->setConfig([
                            'apiKey' => env('MAILCHIMP_API_KEY'),
                            'server' => env('MAILCHIMP_SERVER_PREFIX')
                        ]);

                        $listId = env('MAILCHIMP_LIST_ID');
                        $subscriberHash = md5(strtolower($user->email));

                        $mailchimp->lists->setListMember($listId, $subscriberHash, [
                            "email_address" => $user->email,
                            "status_if_new" => $user->activated_at ? "subscribed" : "pending",
                            "language" => $user->profile->language === 'ca' ? 'ca' : 'es_ES',
                            "merge_fields" => [
                                "FNAME" => $user->first_name,
                                "LNAME" => $user->last_name
                            ],
                            "tags" => $tags
                        ]);

                        // actualizar las tags
                        $tags = [
                            ["name" => "Posicionamiento competitivo y factores críticos",
                                "status" => $user->profile->is_position ? "active" : "inactive"],
                            ["name" => "Especialización productiva y clusterización",
                                "status" => $user->profile->is_specialisation ? "active" : "inactive"],
                            ["name" => "Dinámica empresarial",
                                "status" => $user->profile->is_dynamics ? "active" : "inactive"],
                            ["name" => "Capacidad exportadora",
                                "status" => $user->profile->is_exporter ? "active" : "inactive"],
                            ["name" => "Activación de palancas estratégicas",
                                "status" => $user->profile->is_activation ? "active" : "inactive"],
                            ["name" => "Invitaciones e información sobre nuestros eventos",
                                "status" => $user->profile->is_events ? "active" : "inactive"],
                        ];

                        $mailchimp->lists->updateListMemberTags($listId, $subscriberHash, [
                            "tags" => $tags,
                        ]);

                    } catch (Exception $e) {
                        Flash::error(Lang::get('rw.impulsabalears::lang.errors.newsletter'));
                        Log::error($e->getMessage());
                    }
                }
            });
        });

        \Event::listen('rainlab.user.activate', function ($user) {
            if ($user->profile && ($user->profile->is_newsletter || $user->profile->is_accepted || $user->profile->is_position || $user->profile->is_specialisation || $user->profile->is_dynamics || $user->profile->is_exporter || $user->profile->is_activation || $user->profile->is_events)) {
                try {
                    $mailchimp = new \MailchimpMarketing\ApiClient();

                    $mailchimp->setConfig([
                        'apiKey' => env('MAILCHIMP_API_KEY'),
                        'server' => env('MAILCHIMP_SERVER_PREFIX')
                    ]);

                    $listId = env('MAILCHIMP_LIST_ID');
                    $subscriberHash = md5(strtolower($user->email));

                    $mailchimp->lists->updateListMember($listId, $subscriberHash, [
                        "status" => "subscribed"
                    ]);

                } catch (Exception $e) {
                    Log::error($e->getMessage());
                }
            }
        });

        \Event::listen('rainlab.user.deactivate', function ($user) {
            if ($user->profile && ($user->profile->is_newsletter || $user->profile->is_accepted || $user->profile->is_position || $user->profile->is_specialisation || $user->profile->is_dynamics || $user->profile->is_exporter || $user->profile->is_activation || $user->profile->is_events)) {
                try {
                    $mailchimp = new \MailchimpMarketing\ApiClient();

                    $mailchimp->setConfig([
                        'apiKey' => env('MAILCHIMP_API_KEY'),
                        'server' => env('MAILCHIMP_SERVER_PREFIX')
                    ]);

                    $listId = env('MAILCHIMP_LIST_ID');
                    $subscriberHash = md5(strtolower($user->email));

                    $mailchimp->lists->updateListMember($listId, $subscriberHash, [
                        "status" => "unsubscribed"
                    ]);

                } catch (Exception $e) {
                    Log::error($e->getMessage());
                }
            }
        });

        Users::extend(function ($controller) {
            $controller->bindEvent('page.beforeDisplay', function ($action, $params) {
                BackendMenu::setContext('Rw.Impulsabalears', 'main-menu-private', 'side-menu-users');
            });
        });

        UserGroups::extend(function ($controller) {
            $controller->bindEvent('page.beforeDisplay', function ($action, $params) {
                BackendMenu::setContext('Rw.Impulsabalears', 'main-menu-private', 'side-menu-usergroups');
            });
        });

        \Event::listen('backend.menu.extendItems', function ($manager) {
            $manager->removeMainMenuItem('RainLab.User', 'user');
        });

        \Event::listen('backend.form.extendFields', function ($widget) {

            if (!$widget->getController() instanceof \RainLab\User\Controllers\Users) {
                return;
            }

            // Only apply this listener when the User model is being modified
            if (!$widget->model instanceof \RainLab\User\Models\User) {
                return;
            }

            if (!$widget->model->exists) {
                return;
            }

            Profile::getFromUser($widget->model);

            $widget->addTabFields([
                'profile[phone]' => [
                    'label' => 'rw.impulsabalears::lang.fields.phone',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'text',
                ],
                'profile[company]' => [
                    'label' => 'rw.impulsabalears::lang.fields.company',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'text',
                ],
                'profile[position]' => [
                    'label' => 'rw.impulsabalears::lang.fields.position',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'text',
                ],
                'profile[joomla_id]' => [
                    'label' => 'rw.impulsabalears::lang.fields.joomla_id',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'number',
                    'span' => 'auto'
                ],
                'profile[language]' => [
                    'label' => 'rw.impulsabalears::lang.fields.lang',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'radio',
                    'options' => [
                        'es' => 'ES',
                        'ca' => 'CA'
                    ],
                    'span' => 'auto'
                ],
                'profile[is_newsletter]' => [
                    'label' => 'rw.impulsabalears::lang.fields.is_newsletter',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'switch',
                ],
                'profile[is_accepted]' => [
                    'label' => 'rw.impulsabalears::lang.fields.is_accepted',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'switch',
                ],
                'profile[is_position]' => [
                    'label' => 'rw.impulsabalears::lang.fields.is_position',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'switch',
                ],
                'profile[is_specialisation]' => [
                    'label' => 'rw.impulsabalears::lang.fields.is_specialisation',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'switch',
                ],
                'profile[is_dynamics]' => [
                    'label' => 'rw.impulsabalears::lang.fields.is_dynamics',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'switch',
                ],
                'profile[is_exporter]' => [
                    'label' => 'rw.impulsabalears::lang.fields.is_exporter',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'switch',
                ],
                'profile[is_activation]' => [
                    'label' => 'rw.impulsabalears::lang.fields.is_activation',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'switch',
                ],
                'profile[is_events]' => [
                    'label' => 'rw.impulsabalears::lang.fields.is_events',
                    'tab' => 'rw.impulsabalears::lang.tab.profile',
                    'type' => 'switch',
                ],
            ]);
        });
    }

    private function extendCaptcha()
    {
        CmsController::extend(function($controller) {
            $controller->middleware('Rw\Impulsabalears\Middleware\CaptchaMiddleware');
        });
    }
    
}
