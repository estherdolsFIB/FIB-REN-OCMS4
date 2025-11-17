<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class RatingForm extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = true;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_rating_forms';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $fillable = [
        'cnae_id',
        'island_id',
        'unit_id',
        'year',
        'user_id',
        'treballadors_1',
        'treballadors_2',
        'treballadors_3',
        'treballadors_4',
        'treballadors_5',
        'actiu_no_corr_1',
        'actiu_no_corr_2',
        'actiu_no_corr_3',
        'actiu_no_corr_4',
        'actiu_no_corr_5',
        'actiu_corr_1',
        'actiu_corr_2',
        'actiu_corr_3',
        'actiu_corr_4',
        'actiu_corr_5',
        'deutors_com_1',
        'deutors_com_2',
        'deutors_com_3',
        'deutors_com_4',
        'deutors_com_5',
        'patrimoni_net_1',
        'patrimoni_net_2',
        'patrimoni_net_3',
        'patrimoni_net_4',
        'patrimoni_net_5',
        'passiu_no_corr_1',
        'passiu_no_corr_2',
        'passiu_no_corr_3',
        'passiu_no_corr_4',
        'passiu_no_corr_5',
        'deutes_llarg_1',
        'deutes_llarg_2',
        'deutes_llarg_3',
        'deutes_llarg_4',
        'deutes_llarg_5',
        'deutes_llarg_emp_1',
        'deutes_llarg_emp_2',
        'deutes_llarg_emp_3',
        'deutes_llarg_emp_4',
        'deutes_llarg_emp_5',
        'passiu_corr_1',
        'passiu_corr_2',
        'passiu_corr_3',
        'passiu_corr_4',
        'passiu_corr_5',
        'deutes_curt_1',
        'deutes_curt_2',
        'deutes_curt_3',
        'deutes_curt_4',
        'deutes_curt_5',
        'deutes_curt_emp_1',
        'deutes_curt_emp_2',
        'deutes_curt_emp_3',
        'deutes_curt_emp_4',
        'deutes_curt_emp_5',
        'import_net_1',
        'import_net_2',
        'import_net_3',
        'import_net_4',
        'import_net_5',
        'altres_ingresos_1',
        'altres_ingresos_2',
        'altres_ingresos_3',
        'altres_ingresos_4',
        'altres_ingresos_5',
        'despeses_personal_1',
        'despeses_personal_2',
        'despeses_personal_3',
        'despeses_personal_4',
        'despeses_personal_5',
        'amort_immo_1',
        'amort_immo_2',
        'amort_immo_3',
        'amort_immo_4',
        'amort_immo_5',
        'despeses_finan_1',
        'despeses_finan_2',
        'despeses_finan_3',
        'despeses_finan_4',
        'despeses_finan_5',
        'res_abans_imp_1',
        'res_abans_imp_2',
        'res_abans_imp_3',
        'res_abans_imp_4',
        'res_abans_imp_5',
        'resultat_exercici_1',
        'resultat_exercici_2',
        'resultat_exercici_3',
        'resultat_exercici_4',
        'resultat_exercici_5',
        'is_result'
    ];

    public $nullable = [
        'cnae_id',
        'island_id',
        'unit_id',
        'year',
        'user_id',
        'treballadors_1',
        'treballadors_2',
        'treballadors_3',
        'treballadors_4',
        'treballadors_5',
        'actiu_no_corr_1',
        'actiu_no_corr_2',
        'actiu_no_corr_3',
        'actiu_no_corr_4',
        'actiu_no_corr_5',
        'actiu_corr_1',
        'actiu_corr_2',
        'actiu_corr_3',
        'actiu_corr_4',
        'actiu_corr_5',
        'deutors_com_1',
        'deutors_com_2',
        'deutors_com_3',
        'deutors_com_4',
        'deutors_com_5',
        'patrimoni_net_1',
        'patrimoni_net_2',
        'patrimoni_net_3',
        'patrimoni_net_4',
        'patrimoni_net_5',
        'passiu_no_corr_1',
        'passiu_no_corr_2',
        'passiu_no_corr_3',
        'passiu_no_corr_4',
        'passiu_no_corr_5',
        'deutes_llarg_1',
        'deutes_llarg_2',
        'deutes_llarg_3',
        'deutes_llarg_4',
        'deutes_llarg_5',
        'deutes_llarg_emp_1',
        'deutes_llarg_emp_2',
        'deutes_llarg_emp_3',
        'deutes_llarg_emp_4',
        'deutes_llarg_emp_5',
        'passiu_corr_1',
        'passiu_corr_2',
        'passiu_corr_3',
        'passiu_corr_4',
        'passiu_corr_5',
        'deutes_curt_1',
        'deutes_curt_2',
        'deutes_curt_3',
        'deutes_curt_4',
        'deutes_curt_5',
        'deutes_curt_emp_1',
        'deutes_curt_emp_2',
        'deutes_curt_emp_3',
        'deutes_curt_emp_4',
        'deutes_curt_emp_5',
        'import_net_1',
        'import_net_2',
        'import_net_3',
        'import_net_4',
        'import_net_5',
        'altres_ingresos_1',
        'altres_ingresos_2',
        'altres_ingresos_3',
        'altres_ingresos_4',
        'altres_ingresos_5',
        'despeses_personal_1',
        'despeses_personal_2',
        'despeses_personal_3',
        'despeses_personal_4',
        'despeses_personal_5',
        'amort_immo_1',
        'amort_immo_2',
        'amort_immo_3',
        'amort_immo_4',
        'amort_immo_5',
        'despeses_finan_1',
        'despeses_finan_2',
        'despeses_finan_3',
        'despeses_finan_4',
        'despeses_finan_5',
        'resultat_exercici_1',
        'resultat_exercici_2',
        'resultat_exercici_3',
        'resultat_exercici_4',
        'resultat_exercici_5',
        'is_result'
    ];

    public $hasMany = [
        'ratingTemplate' => [
            RatingTemplate::class,
            'key' => 'id',
            'otherKey' => 'form_id'
        ],
    ];

    

    public $belongsTo = [
        'cnae' => [
            Cnae::class,
            'key' => 'cnae_id',
            'otherKey' => 'id'
        ],
        'ratingisland' => [
            RatingIsland::class,
            'key' => 'island_id',
            'otherKey' => 'id'
        ],
        'ratingunit' => [
            RatingUnit::class,
            'key' => 'unit_id',
            'otherKey' => 'id'
        ],
    ];
}
