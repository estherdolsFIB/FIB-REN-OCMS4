<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRatingForms extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_rating_forms', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('cnae_id')->nullable();
            $table->integer('island_id')->nullable();
            $table->integer('unit_id')->nullable();
            $table->integer('year')->nullable();
            $table->integer('user_id');
            $table->integer('treballadors_1')->nullable();
            $table->integer('treballadors_2')->nullable();
            $table->integer('treballadors_3')->nullable();
            $table->integer('treballadors_4')->nullable();
            $table->integer('treballadors_5')->nullable();
            $table->decimal('actiu_no_corr_1', 18, 8)->nullable();
            $table->decimal('actiu_no_corr_2', 18, 8)->nullable();
            $table->decimal('actiu_no_corr_3', 18, 8)->nullable();
            $table->decimal('actiu_no_corr_4', 18, 8)->nullable();
            $table->decimal('actiu_no_corr_5', 18, 8)->nullable();
            $table->decimal('actiu_corr_1', 18, 8)->nullable();
            $table->decimal('actiu_corr_2', 18, 8)->nullable();
            $table->decimal('actiu_corr_3', 18, 8)->nullable();
            $table->decimal('actiu_corr_4', 18, 8)->nullable();
            $table->decimal('actiu_corr_5', 18, 8)->nullable();
            $table->decimal('deutors_com_1', 18, 8)->nullable();
            $table->decimal('deutors_com_2', 18, 8)->nullable();
            $table->decimal('deutors_com_3', 18, 8)->nullable();
            $table->decimal('deutors_com_4', 18, 8)->nullable();
            $table->decimal('deutors_com_5', 18, 8)->nullable();
            $table->decimal('patrimoni_net_1', 18, 8)->nullable();
            $table->decimal('patrimoni_net_2', 18, 8)->nullable();
            $table->decimal('patrimoni_net_3', 18, 8)->nullable();
            $table->decimal('patrimoni_net_4', 18, 8)->nullable();
            $table->decimal('patrimoni_net_5', 18, 8)->nullable();
            $table->decimal('passiu_no_corr_1', 18, 8)->nullable();
            $table->decimal('passiu_no_corr_2', 18, 8)->nullable();
            $table->decimal('passiu_no_corr_3', 18, 8)->nullable();
            $table->decimal('passiu_no_corr_4', 18, 8)->nullable();
            $table->decimal('passiu_no_corr_5', 18, 8)->nullable();
            $table->decimal('deutes_llarg_1', 18, 8)->nullable();
            $table->decimal('deutes_llarg_2', 18, 8)->nullable();
            $table->decimal('deutes_llarg_3', 18, 8)->nullable();
            $table->decimal('deutes_llarg_4', 18, 8)->nullable();
            $table->decimal('deutes_llarg_5', 18, 8)->nullable();
            $table->decimal('deutes_llarg_emp_1', 18, 8)->nullable();
            $table->decimal('deutes_llarg_emp_2', 18, 8)->nullable();
            $table->decimal('deutes_llarg_emp_3', 18, 8)->nullable();
            $table->decimal('deutes_llarg_emp_4', 18, 8)->nullable();
            $table->decimal('deutes_llarg_emp_5', 18, 8)->nullable();
            $table->decimal('passiu_corr_1', 18, 8)->nullable();
            $table->decimal('passiu_corr_2', 18, 8)->nullable();
            $table->decimal('passiu_corr_3', 18, 8)->nullable();
            $table->decimal('passiu_corr_4', 18, 8)->nullable();
            $table->decimal('passiu_corr_5', 18, 8)->nullable();
            $table->decimal('deutes_curt_1', 18, 8)->nullable();
            $table->decimal('deutes_curt_2', 18, 8)->nullable();
            $table->decimal('deutes_curt_3', 18, 8)->nullable();
            $table->decimal('deutes_curt_4', 18, 8)->nullable();
            $table->decimal('deutes_curt_5', 18, 8)->nullable();
            $table->decimal('deutes_curt_emp_1', 18, 8)->nullable();
            $table->decimal('deutes_curt_emp_2', 18, 8)->nullable();
            $table->decimal('deutes_curt_emp_3', 18, 8)->nullable();
            $table->decimal('deutes_curt_emp_4', 18, 8)->nullable();
            $table->decimal('deutes_curt_emp_5', 18, 8)->nullable();
            $table->decimal('import_net_1', 18, 8)->nullable();
            $table->decimal('import_net_2', 18, 8)->nullable();
            $table->decimal('import_net_3', 18, 8)->nullable();
            $table->decimal('import_net_4', 18, 8)->nullable();
            $table->decimal('import_net_5', 18, 8)->nullable();
            $table->decimal('altres_ingresos_1', 18, 8)->nullable();
            $table->decimal('altres_ingresos_2', 18, 8)->nullable();
            $table->decimal('altres_ingresos_3', 18, 8)->nullable();
            $table->decimal('altres_ingresos_4', 18, 8)->nullable();
            $table->decimal('altres_ingresos_5', 18, 8)->nullable();
            $table->decimal('despeses_personal_1', 18, 8)->nullable();
            $table->decimal('despeses_personal_2', 18, 8)->nullable();
            $table->decimal('despeses_personal_3', 18, 8)->nullable();
            $table->decimal('despeses_personal_4', 18, 8)->nullable();
            $table->decimal('despeses_personal_5', 18, 8)->nullable();
            $table->decimal('amort_immo_1', 18, 8)->nullable();
            $table->decimal('amort_immo_2', 18, 8)->nullable();
            $table->decimal('amort_immo_3', 18, 8)->nullable();
            $table->decimal('amort_immo_4', 18, 8)->nullable();
            $table->decimal('amort_immo_5', 18, 8)->nullable();
            $table->decimal('despeses_finan_1', 18, 8)->nullable();
            $table->decimal('despeses_finan_2', 18, 8)->nullable();
            $table->decimal('despeses_finan_3', 18, 8)->nullable();
            $table->decimal('despeses_finan_4', 18, 8)->nullable();
            $table->decimal('despeses_finan_5', 18, 8)->nullable();
            $table->decimal('res_abans_imp_1', 18, 8)->nullable();
            $table->decimal('res_abans_imp_2', 18, 8)->nullable();
            $table->decimal('res_abans_imp_3', 18, 8)->nullable();
            $table->decimal('res_abans_imp_4', 18, 8)->nullable();
            $table->decimal('res_abans_imp_5', 18, 8)->nullable();
            $table->decimal('resultat_exercici_1', 18, 8)->nullable();
            $table->decimal('resultat_exercici_2', 18, 8)->nullable();
            $table->decimal('resultat_exercici_3', 18, 8)->nullable();
            $table->decimal('resultat_exercici_4', 18, 8)->nullable();
            $table->decimal('resultat_exercici_5', 18, 8)->nullable();
            $table->integer('measure_id')->nullable();
            $table->boolean('is_result');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_rating_forms');
    }
}
