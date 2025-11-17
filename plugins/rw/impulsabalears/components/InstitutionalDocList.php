<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use FontLib\Table\Type\post;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\DocCategory;
use Rw\Impulsabalears\Models\Media;
use Rw\Impulsabalears\Models\MediaPost;

/**
 * InstitutionalDocList Component
 */
class InstitutionalDocList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'InstitutionalDocList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $categories = DocCategory::get();

        $this->page['categories'] = $categories;
    }
}
