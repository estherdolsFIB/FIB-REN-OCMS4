<?php


namespace RW\Utils\Behaviors;


use October\Rain\Extension\ExtensionBase;
use RW\Utils\Models\DynamicSeo;

class SeoExtendableModel extends ExtensionBase
{
    protected $model;

    public function __construct($model)
    {
//        parent::__construct($model);

        $this->model = $model;
        $this->model->morphOne['rwSeo'] = [
            DynamicSeo::class,
            'name' => 'seoable'
        ];

    }

}
