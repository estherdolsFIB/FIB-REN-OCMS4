<?php 
require dirname(__FILE__) . '/source/mysqlicrud/MysqliCrud.php';
$mysqliCrud =  new MysqliCrud();

//CANVIAR ORDRE COLUMNES BD
//ALTER TABLE articles CHANGE mapa_zoom mapa_zoom VARCHAR(2) NOT NULL AFTER mapa_europa_illes;

$mysqliCrud->table ( 'articles' );
$mysqliCrud->order ( 'grup', 'ASC' );
$mysqliCrud->order ( 'ordre_element', 'ASC' );
$mysqliCrud->tableAlias('Factors crítics');

$mysqliCrud->theme('bootstrap01');

$mysqliCrud->autoType(true);
$mysqliCrud->addNoCol(true);

$mysqliCrud->alias ( 'id', 'Id' )
	->alias ( 'modificat_per', 'Modificat' )
	->alias('category_id','Canal')
	->alias('ordre_element','Ordre del factor')
	->alias ( 'grup', 'Grup' )
	->alias ( 'idioma', 'Idioma' )
	->alias ( 'equivalencia_idioma', 'ID fc idioma' )
	->alias ( 'situacio', 'Situació' )
	->alias ( 'evolucio', 'Evolució' )
	->alias ( 'posicio', 'Posició' )
	->alias ( 'periode_referencia', 'Periodo de referencia' )
	->alias ( 'article_title', 'Títol del factor' )
	->alias ( 'article_date', 'Actualitzat' )
	->alias ( 'proxima_actualitzacio', 'Data actualització' )
	->alias ( 'descripcio_actualitzacio', 'Sistema d\'alertes' )
	->alias ( 'afegir_alerta', 'Afegir a sistema d\'alertes' )

	->alias ( 'article_summary', 'Fonts' )
	->alias ( 'nom_plantilla', 'Nom de la plantilla' )
	->alias ( 'peu', 'Peu' )
	->alias ( 'activat', '<b>Activat</b>' )
	->alias ( 'data_modificacio_dades', 'Darrera actualizació')
	->alias ( 'cercle_valor', 'Valor' )
		->alias ( 'cercle_color', 'Color' )
			->alias ( 'cercle_titol', 'Títol del valor' )
				->alias ( 'cercle_periode', 'Període del valor' )
					->alias ( 'cercle_ajuda', 'Ajuda' )
						->alias ( 'cercle_files', 'Files' )
							->alias ( 'cercle_columnes', 'Columnes' )
								->alias ( 'cercle_x', 'Posició x')
									->alias ( 'cercle_y', 'Posició y' )
	->alias ( 'cercle_valor_1', 'Valor' )
		->alias ( 'cercle_color_1', 'Color' )
			->alias ( 'cercle_titol_1', 'Títol del valor' )
				->alias ( 'cercle_periode_1', 'Període del valor' )
					->alias ( 'cercle_ajuda_1', 'Ajuda' )
						->alias ( 'cercle_files_1', 'Files' )
							->alias ( 'cercle_columnes_1', 'Columnes' )
								->alias ( 'cercle_x_1', 'Posició x')
									->alias ( 'cercle_y_1', 'Posició y' )
	->alias ( 'cercle_valor_2', 'Valor' )
		->alias ( 'cercle_color_2', 'Color' )
			->alias ( 'cercle_titol_2', 'Títol del valor' )
				->alias ( 'cercle_periode_2', 'Període del valor' )
					->alias ( 'cercle_ajuda_2', 'Ajuda' )
						->alias ( 'cercle_files_2', 'Files' )
							->alias ( 'cercle_columnes_2', 'Columnes' )
								->alias ( 'cercle_x_2', 'Posició x')
									->alias ( 'cercle_y_2', 'Posició y' )
									
	->alias ( 'tecla_titol', 'Títol' )
		->alias ( 'tecla_component_esquerre', 'Component esquerre' )
			->alias ( 'tecla_valor_esquerre', 'Valor esquerre' )
				->alias ( 'tecla_unitat_esquerre', 'Unitat esquerra' )
					->alias ( 'tecla_color_esquerre', 'Color esquerre' )
						->alias ( 'tecla_periode', 'Període del valor' )
							->alias ( 'tecla_component_dret', 'Component dret' )
								->alias ( 'tecla_valor_dret', 'Valor dret' )
									->alias ( 'tecla_unitat_dret', 'Unitat dreta' )
										->alias ( 'tecla_color_dret', 'Color dret' )
											->alias ( 'tecla_files', 'Files' )
												->alias ( 'tecla_columnes', 'Columnes' )
													->alias ( 'tecla_x', 'Posició x')
														->alias ( 'tecla_y', 'Posició y' )
	->alias ( 'tecla_1_titol', 'Títol' )
		->alias ( 'tecla_1_component_esquerre', 'Component esquerre' )
			->alias ( 'tecla_1_valor_esquerre', 'Valor esquerre' )
				->alias ( 'tecla_1_unitat_esquerre', 'Unitat esquerra' )
					->alias ( 'tecla_1_color_esquerre', 'Color esquerre' )
						->alias ( 'tecla_1_periode', 'Període del valor' )
							->alias ( 'tecla_1_component_dret', 'Component dret' )
								->alias ( 'tecla_1_valor_dret', 'Valor dret' )
									->alias ( 'tecla_1_unitat_dret', 'Unitat dreta' )
										->alias ( 'tecla_1_color_dret', 'Color dret' )
											->alias ( 'tecla_1_files', 'Files' )
												->alias ( 'tecla_1_columnes', 'Columnes' )
													->alias ( 'tecla_1_x', 'Posició x')
														->alias ( 'tecla_1_y', 'Posició y' )
	->alias ( 'tecla_2_titol', 'Títol' )
		->alias ( 'tecla_2_component_esquerre', 'Component esquerre' )
			->alias ( 'tecla_2_valor_esquerre', 'Valor esquerre' )
				->alias ( 'tecla_2_unitat_esquerre', 'Unitat esquerra' )
					->alias ( 'tecla_2_color_esquerre', 'Color esquerre' )
						->alias ( 'tecla_2_periode', 'Període del valor' )
							->alias ( 'tecla_2_component_dret', 'Component dret' )
								->alias ( 'tecla_2_valor_dret', 'Valor dret' )
									->alias ( 'tecla_2_unitat_dret', 'Unitat dreta' )
										->alias ( 'tecla_2_color_dret', 'Color dret' )
											->alias ( 'tecla_2_files', 'Files' )
												->alias ( 'tecla_2_columnes', 'Columnes' )
													->alias ( 'tecla_2_x', 'Posició x')
														->alias ( 'tecla_2_y', 'Posició y' )
									
	->alias ( 'text_horitzontal_files', 'Files' )
		->alias ( 'text_horitzontal_columnes', 'Columnes' )
			->alias ( 'text_horitzontal_x', 'Posició x' )
				->alias ( 'text_horitzontal_y', 'Posició y' )
					->alias ( 'text_horitzontal_ajuda', 'Ajuda' )
					->alias ( 'text_horitzontal', 'Contingut 1' )
						->alias ( 'text_horitzontal_taula_1', 'Contingut 2' )
							->alias ( 'text_horitzontal_taula_2', 'Contingut 3' )
								->alias ( 'text_horitzontal_taula_3', 'Contingut 4' )
								
	->alias ( 'taula_1_ajuda', 'Ajuda' )
		->alias ( 'taula_1', 'Contingut 1' )
			->alias ( 'taula_1_taula_1', 'Contingut 2' )
				->alias ( 'taula_1_taula_2', 'Contingut 3' )
					->alias ( 'taula_1_taula_3', 'Contingut 4' )
						->alias ( 'taula_1_files', 'Files' )
							->alias ( 'taula_1_columnes', 'Columnes' )
								->alias ( 'taula_1_x', 'Posició x' )
									->alias ( 'taula_1_y', 'Posició y' )
	->alias ( 'taula_2_ajuda', 'Ajuda' )
		->alias ( 'taula_2', 'Contingut 1' )
			->alias ( 'taula_2_taula_1', 'Contingut 2' )
					->alias ( 'taula_2_taula_2', 'Contingut 3' )
						->alias ( 'taula_2_taula_3', 'Contingut 4' )
							->alias ( 'taula_2_files', 'Files' )
								->alias ( 'taula_2_columnes', 'Columnes' )
									->alias ( 'taula_2_x', 'Posició x' )
										->alias ( 'taula_2_y', 'Posició y' )
	->alias ( 'accelerador_titol', 'Títol' )
		->alias ( 'accelerador_minim', 'Mínim' )
			->alias ( 'accelerador_maxim', 'Màxim' )
				->alias ( 'accelerador_valor', 'Valor' )
					->alias ( 'accelerador_concepte', 'Concepte' )
						->alias ( 'accelerador_valors', 'Valors' )
							->alias ( 'accelerador_periodes', 'Períodes' )
								->alias ( 'accelerador_ajuda', 'Ajuda' )
									->alias ( 'accelerador_files', 'Files' )
										->alias ( 'accelerador_columnes', 'Columnes' )
											->alias ( 'accelerador_x', 'Posició x' )
												->alias ( 'accelerador_y', 'Posició y' )
													->alias ( 'accelerador_selector_titol', 'Títol del selector' )
													->alias ( 'accelerador_selector_noms', 'Noms' )
													->alias ( 'accelerador_selector_valors', 'Valors')
	->alias ( 'accelerador_titol_2', 'Títol' )
		->alias ( 'accelerador_minim_2', 'Mínim' )
			->alias ( 'accelerador_maxim_2', 'Màxim' )
				->alias ( 'accelerador_valor_2', 'Valor' )
					->alias ( 'accelerador_concepte_2', 'Concepte' )
						->alias ( 'accelerador_valors_2', 'Valors' )
							->alias ( 'accelerador_periodes_2', 'Períodes' )
								->alias ( 'accelerador_ajuda_2', 'Ajuda' )
									->alias ( 'accelerador_files_2', 'Files' )
										->alias ( 'accelerador_columnes_2', 'Columnes' )
											->alias ( 'accelerador_x_2', 'Posició x' )
												->alias ( 'accelerador_y_2', 'Posició y' )
													->alias ( 'accelerador_selector_titol_2', 'Títol del selector' )
													->alias ( 'accelerador_selector_noms_2', 'Noms' )
													->alias ( 'accelerador_selector_valors_2', 'Valors')
		->alias ( 'accelerador_titol_3', 'Títol' )
		->alias ( 'accelerador_minim_3', 'Mínim' )
			->alias ( 'accelerador_maxim_3', 'Màxim' )
				->alias ( 'accelerador_valor_3', 'Valor' )
					->alias ( 'accelerador_concepte_3', 'Concepte' )
						->alias ( 'accelerador_valors_3', 'Valors' )
							->alias ( 'accelerador_periodes_3', 'Períodes' )
								->alias ( 'accelerador_ajuda_3', 'Ajuda' )
									->alias ( 'accelerador_files_3', 'Files' )
										->alias ( 'accelerador_columnes_3', 'Columnes' )
											->alias ( 'accelerador_x_3', 'Posició x' )
												->alias ( 'accelerador_y_3', 'Posició y' )
													->alias ( 'accelerador_selector_titol_3', 'Títol del selector' )
													->alias ( 'accelerador_selector_noms_3', 'Noms' )
													->alias ( 'accelerador_selector_valors_3', 'Valors')
	->alias ( 'grafic_linia_titol', 'Títol' )
	->alias ( 'grafic_linia_llegenda', 'Posició de la llegenda' )
	->alias ( 'grafic_linia_any_inici', 'Any inici sèries' )
	->alias ( 'tipus_de_valor', 'Tipus de valor' )
	
	->alias ( 'grafic_linia_valor_max', 'Valor màxim' )
	->alias ( 'grafic_linia_valor_min', 'Valor mínim' )
	->alias ( 'grafic_linia_escala', 'Escala eix Y' )
											
		->alias ( 'grafic_linia_titol_grafic', 'Títol gràfica' )
			->alias ( 'grafic_linia_llegenda_x', 'Llegenda eix x' )
				->alias ( 'grafic_linia_llegenda_y', 'Llegenda eix y' )
					->alias ( 'grafic_linia_nom_linia_1', 'Sèrie 0 - Nom' )
						->alias ( 'grafic_linia_mesos_linia_1', 'Noms mesos' )
							->alias ( 'grafic_linia_valors_mesos_linia_1', 'Valors mesos' )
								->alias ( 'grafic_linia_trimestres_linia_1', 'Noms trimestres' )
									->alias ( 'grafic_linia_valors_trimestres_linia_1', 'Valors trimestres' )
										->alias ( 'grafic_linia_anys_linia_1', 'Noms anys' )
											->alias ( 'grafic_linia_valors_anys_linia_1', 'Valors anys' )
					->alias ( 'grafic_linia_nom_linia_2', 'Sèrie 2 - Nom' )
							->alias ( 'grafic_linia_valors_mesos_linia_2', 'Sèrie 2 - Valors mesos' )
									->alias ( 'grafic_linia_valors_trimestres_linia_2', 'Sèrie 2 - Valors trimestres' )
											->alias ( 'grafic_linia_valors_anys_linia_2', 'Sèrie 2 - Valors anys' )
					->alias ( 'grafic_linia_nom_linia_3', 'Sèrie 3 - Nom' )
							->alias ( 'grafic_linia_valors_mesos_linia_3', 'Sèrie 3 - Valors mesos' )
									->alias ( 'grafic_linia_valors_trimestres_linia_3', 'Sèrie 3 - Valors trimestres' )
											->alias ( 'grafic_linia_valors_anys_linia_3', 'Sèrie 3 - Valors anys' )
					->alias ( 'grafic_linia_nom_linia_4', 'Sèrie 4 - Nom' )
						->alias ( 'grafic_linia_valors_mesos_linia_4', 'Sèrie 4 - Valors mesos' )
								->alias ( 'grafic_linia_valors_trimestres_linia_4', 'Sèrie 4 - Valors trimestres' )
										->alias ( 'grafic_linia_valors_anys_linia_4', 'Sèrie 4 - Valors anys' )
										->alias ( 'grafic_linia_ajuda', 'Ajuda' )
										
					->alias ( 'selector_1_titol', 'Títol del selector' )	
					->alias ( 'selector_1_linia_noms', 'Noms' )
						->alias ( 'selector_1_linia_valors_mesos', 'Valors mesos' )
								->alias ( 'selector_1_linia_valors_trimestres', 'Valors trimestres' )
										->alias ( 'selector_1_linia_valors_anys', 'Valors anys' )
									
					->alias ( 'selector_1_linia_1_nom', 'Sèrie 1 - Nom' )
						->alias ( 'selector_1_linia_1_valors_mesos', 'Sèrie 1 - Valors mesos' )
								->alias ( 'selector_1_linia_1_valors_trimestres', 'Sèrie 1 - Valors trimestres' )
										->alias ( 'selector_1_linia_1_valors_anys', 'Sèrie 1 - Valors anys' )

					->alias ( 'selector_1_linia_2_nom', 'Sèrie 2 - Nom' )
						->alias ( 'selector_1_linia_2_valors_mesos', 'Sèrie 2 - Valors mesos' )
								->alias ( 'selector_1_linia_2_valors_trimestres', 'Sèrie 2 - Valors trimestres' )
										->alias ( 'selector_1_linia_2_valors_anys', 'Sèrie 2 - Valors anys' )
						
						->alias ( 'selector_1_linia_3_nom', 'Sèrie 3 - Nom' )
							->alias ( 'selector_1_linia_3_valors_mesos', 'Sèrie 3 - Valors mesos' )
									->alias ( 'selector_1_linia_3_valors_trimestres', 'Sèrie 3 - Valors trimestres' )
											->alias ( 'selector_1_linia_3_valors_anys', 'Sèrie 3 - Valors anys' )
						
						->alias ( 'selector_1_linia_4_nom', 'Sèrie 4 - Nom' )
							->alias ( 'selector_1_linia_4_valors_mesos', 'Sèrie 4 - Valors mesos' )
									->alias ( 'selector_1_linia_4_valors_trimestres', 'Sèrie 4 - Valors trimestres' )
											->alias ( 'selector_1_linia_4_valors_anys', 'Sèrie 4 - Valors anys' )
											
						
						
						->alias ( 'selector_2_titol', 'Títol del selector' )	
							->alias ( 'selector_2_linia_noms', 'Noms' )
								->alias ( 'selector_2_linia_valors_mesos', 'Valors mesos' )
									->alias ( 'selector_2_linia_valors_trimestres', 'Valors trimestres' )
										->alias ( 'selector_2_linia_valors_anys', 'Valors anys' )
														
					->alias ( 'selector_2_linia_1_nom', 'Sèrie 1 - Nom' )
						->alias ( 'selector_2_linia_1_valors_mesos', 'Sèrie 1 - Valors mesos' )
								->alias ( 'selector_2_linia_1_valors_trimestres', 'Sèrie 1 - Valors trimestres' )
										->alias ( 'selector_2_linia_1_valors_anys', 'Sèrie 1 - Valors anys' )

					->alias ( 'selector_2_linia_2_nom', 'Sèrie 2 - Nom' )
						->alias ( 'selector_2_linia_2_valors_mesos', 'Sèrie 2 - Valors mesos' )
								->alias ( 'selector_2_linia_2_valors_trimestres', 'Sèrie 2 - Valors trimestres' )
										->alias ( 'selector_2_linia_2_valors_anys', 'Sèrie 2 - Valors anys' )
						
						->alias ( 'selector_2_linia_3_nom', 'Sèrie 3 - Nom' )
							->alias ( 'selector_2_linia_3_valors_mesos', 'Sèrie 3 - Valors mesos' )
									->alias ( 'selector_2_linia_3_valors_trimestres', 'Sèrie 3 - Valors trimestres' )
											->alias ( 'selector_2_linia_3_valors_anys', 'Sèrie 3 - Valors anys' )
						
						->alias ( 'selector_2_linia_4_nom', 'Sèrie 4 - Nom' )
							->alias ( 'selector_2_linia_4_valors_mesos', 'Sèrie 4 - Valors mesos' )
									->alias ( 'selector_2_linia_4_valors_trimestres', 'Sèrie 4 - Valors trimestres' )
											->alias ( 'selector_2_linia_4_valors_anys', 'Sèrie 4 - Valors anys' )
											
							->alias ( 'selector_3_titol', 'Títol del selector' )					
					->alias ( 'selector_3_linia_noms', 'Noms' )
						->alias ( 'selector_3_linia_valors_mesos', 'Valors mesos' )
								->alias ( 'selector_3_linia_valors_trimestres', 'Valors trimestres' )
										->alias ( 'selector_3_linia_valors_anys', 'Valors anys' )
																					
										
											->alias ( 'grafic_linia_visualitzacio_mesos', 'Tipus (Mensual)' )
											->alias ( 'grafic_linia_visualitzacio_trimestres', 'Tipus (Trimestral)' )
											->alias ( 'grafic_linia_visualitzacio_anys', 'Tipus (Anual)' )
											
											->alias ( 'grafic_linia_files', 'Files' )
											->alias ( 'grafic_linia_columnes', 'Columnes' )
											->alias ( 'grafic_linia_posicio_x', 'Posició x' )
											->alias ( 'grafic_linia_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_linia_2_titol', 'Títol' )
											->alias ( 'grafic_linia_2_llegenda', 'Posició de la llegenda' )
											->alias ( 'grafic_linia_2_any_inici', 'Any inici sèries' )
											->alias ( 'grafic_linia_2_tipus_de_valor', 'Tipus de valor' )
											
											->alias ( 'grafic_linia_2_valor_max', 'Valor màxim' )
											->alias ( 'grafic_linia_2_valor_min', 'Valor mínim' )
											->alias ( 'grafic_linia_2_escala', 'Escala eix Y' )
	
											->alias ( 'grafic_linia_2_ajuda', 'Ajuda' )
											->alias ( 'grafic_linia_2_nom_linia_1', 'Sèrie 0 - Nom' )
											->alias ( 'grafic_linia_2_mesos_linia_1', 'Noms mesos' )
												->alias ( 'grafic_linia_2_valors_mesos_linia_1', 'Valors mesos' )
													->alias ( 'grafic_linia_2_trimestres_linia_1', 'Noms trimestres' )
														->alias ( 'grafic_linia_2_valors_trimestres_linia_1', 'Valors trimestres' )
															->alias ( 'grafic_linia_2_anys_linia_1', 'Noms anys' )
																->alias ( 'grafic_linia_2_valors_anys_linia_1', 'Valors anys' )
										->alias ( 'grafic_linia_2_nom_linia_2', 'Sèrie 2 - Nom' )
												->alias ( 'grafic_linia_2_valors_mesos_linia_2', 'Sèrie 2 - Valors mesos' )
														->alias ( 'grafic_linia_2_valors_trimestres_linia_2', 'Sèrie 2 - Valors trimestres' )
																->alias ( 'grafic_linia_2_valors_anys_linia_2', 'Sèrie 2 - Valors anys' )
											
											->alias ( 'grafic_linia_2_visualitzacio_mesos', 'Tipus (Mensual)' )
											->alias ( 'grafic_linia_2_visualitzacio_trimestres', 'Tipus (Trimestral)' )
											->alias ( 'grafic_linia_2_visualitzacio_anys', 'Tipus (Anual)' )
											
											->alias ( 'grafic_linia_2_selector_1_titol', 'Títol del selector' )	
											->alias ( 'grafic_linia_2_selector_1_linia_noms', 'Noms' )
											->alias ( 'grafic_linia_2_selector_1_linia_valors_mesos', 'Valors mesos' )
											->alias ( 'grafic_linia_2_selector_1_linia_valors_trimestres', 'Valors trimestres' )
											->alias ( 'grafic_linia_2_selector_1_linia_valors_anys', 'Valors anys' )
															
											->alias ( 'grafic_linia_2_selector_1_linia_1_nom', 'Sèrie 1 - Nom' )
											->alias ( 'grafic_linia_2_selector_1_linia_1_valors_mesos', 'Sèrie 1 - Valors mesos' )
											->alias ( 'grafic_linia_2_selector_1_linia_1_valors_trimestres', 'Sèrie 1 - Valors trimestres' )
											->alias ( 'grafic_linia_2_selector_1_linia_1_valors_anys', 'Sèrie 1 - Valors anys' )

											->alias ( 'grafic_linia_2_selector_1_linia_2_nom', 'Sèrie 2 - Nom' )
											->alias ( 'grafic_linia_2_selector_1_linia_2_valors_mesos', 'Sèrie 2 - Valors mesos' )
											->alias ( 'grafic_linia_2_selector_1_linia_2_valors_trimestres', 'Sèrie 2 - Valors trimestres' )
											->alias ( 'grafic_linia_2_selector_1_linia_2_valors_anys', 'Sèrie 2 - Valors anys' )
	
											->alias ( 'grafic_linia_2_selector_2_titol', 'Títol del selector' )	
											->alias ( 'grafic_linia_2_selector_2_linia_noms', 'Noms' )
											->alias ( 'grafic_linia_2_selector_2_linia_valors_mesos', 'Valors mesos' )
											->alias ( 'grafic_linia_2_selector_2_linia_valors_trimestres', 'Valors trimestres' )
											->alias ( 'grafic_linia_2_selector_2_linia_valors_anys', 'Valors anys' )
															
											->alias ( 'grafic_linia_2_selector_2_linia_1_nom', 'Sèrie 1 - Nom' )
											->alias ( 'grafic_linia_2_selector_2_linia_1_valors_mesos', 'Sèrie 1 - Valors mesos' )
											->alias ( 'grafic_linia_2_selector_2_linia_1_valors_trimestres', 'Sèrie 1 - Valors trimestres' )
											->alias ( 'grafic_linia_2_selector_2_linia_1_valors_anys', 'Sèrie 1 - Valors anys' )

											->alias ( 'grafic_linia_2_selector_2_linia_2_nom', 'Sèrie 2 - Nom' )
											->alias ( 'grafic_linia_2_selector_2_linia_2_valors_mesos', 'Sèrie 2 - Valors mesos' )
											->alias ( 'grafic_linia_2_selector_2_linia_2_valors_trimestres', 'Sèrie 2 - Valors trimestres' )
											->alias ( 'grafic_linia_2_selector_2_linia_2_valors_anys', 'Sèrie 2 - Valors anys' )
											
											->alias ( 'grafic_linia_2_selector_3_titol', 'Títol del selector' )					
											->alias ( 'grafic_linia_2_selector_3_linia_noms', 'Noms' )
											->alias ( 'grafic_linia_2_selector_3_linia_valors_mesos', 'Valors mesos' )
											->alias ( 'grafic_linia_2_selector_3_linia_valors_trimestres', 'Valors trimestres' )
											->alias ( 'grafic_linia_2_selector_3_linia_valors_anys', 'Valors anys' )
											
											->alias ( 'grafic_linia_2_files', 'Files' )
											->alias ( 'grafic_linia_2_columnes', 'Columnes' )
											->alias ( 'grafic_linia_2_posicio_x', 'Posició x' )
											->alias ( 'grafic_linia_2_posicio_y', 'Posició y' )
					
											->alias ( 'grafic_formatge_titol', 'Títol' )
											->alias ( 'grafic_formatge_periode_inici', 'Any període inicial' )
											->alias ( 'grafic_formatge_periodes', 'Períodes' )
											->alias ( 'grafic_formatge_nom_valors', 'Noms categories' )
											->alias ( 'grafic_formatge_valors_serie_1', 'Sèrie període 1' )
											->alias ( 'grafic_formatge_valors_serie_2', 'Sèrie període 2' )
											->alias ( 'grafic_formatge_valors_serie_3', 'Sèrie període 3' )
											->alias ( 'grafic_formatge_valors_serie_4', 'Sèrie període 4' )
											->alias ( 'grafic_formatge_valors_serie_5', 'Sèrie període 5' )
											->alias ( 'grafic_formatge_valors_serie_6', 'Sèrie període 6' )
											->alias ( 'grafic_formatge_valors_serie_7', 'Sèrie període 7' )
											->alias ( 'grafic_formatge_valors_serie_8', 'Sèrie període 8' )
											->alias ( 'grafic_formatge_valors_serie_9', 'Sèrie període 9' )
											->alias ( 'grafic_formatge_valors_serie_10', 'Sèrie període 10' )
											
											->alias ( 'grafic_formatge_nom_subvalors', 'Noms categories' )
											->alias ( 'grafic_formatge_relacio_subvalors', 'Relació donut/formatge' )
											
											->alias ( 'grafic_formatge_subvalors_serie_1', 'Subsèries període 1' )
											->alias ( 'grafic_formatge_subvalors_serie_2', 'Subsèries període 2' )
											->alias ( 'grafic_formatge_subvalors_serie_3', 'Subsèries període 3' )
											->alias ( 'grafic_formatge_subvalors_serie_4', 'Subsèries període 4' )
											->alias ( 'grafic_formatge_subvalors_serie_5', 'Subsèries període 5' )
											->alias ( 'grafic_formatge_subvalors_serie_6', 'Subsèries període 6' )
											->alias ( 'grafic_formatge_subvalors_serie_7', 'Subsèries període 7' )
											->alias ( 'grafic_formatge_subvalors_serie_8', 'Subsèries període 8' )
											->alias ( 'grafic_formatge_subvalors_serie_9', 'Subsèries període 9' )
											->alias ( 'grafic_formatge_subvalors_serie_10', 'Subsèries període 10' )
											
											->alias ( 'grafic_formatge_ajuda', 'Ajuda' )
											->alias ( 'grafic_formatge_files', 'Files' )
											->alias ( 'grafic_formatge_columnes', 'Columnes' )
											->alias ( 'grafic_formatge_posicio_x', 'Posició x' )
											->alias ( 'grafic_formatge_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_formatge_2_titol', 'Títol' )
											->alias ( 'grafic_formatge_2_periode_inici', 'Any període inicial' )
											->alias ( 'grafic_formatge_2_periodes', 'Períodes' )
											->alias ( 'grafic_formatge_2_nom_valors', 'Noms categories' )
											->alias ( 'grafic_formatge_2_valors_serie_1', 'Sèrie període 1' )
											->alias ( 'grafic_formatge_2_valors_serie_2', 'Sèrie període 2' )
											->alias ( 'grafic_formatge_2_valors_serie_3', 'Sèrie període 3' )
											->alias ( 'grafic_formatge_2_valors_serie_4', 'Sèrie període 4' )
											->alias ( 'grafic_formatge_2_valors_serie_5', 'Sèrie període 5' )
											->alias ( 'grafic_formatge_2_valors_serie_6', 'Sèrie període 6' )
											->alias ( 'grafic_formatge_2_valors_serie_7', 'Sèrie període 7' )
											->alias ( 'grafic_formatge_2_valors_serie_8', 'Sèrie període 8' )
											->alias ( 'grafic_formatge_2_valors_serie_9', 'Sèrie període 9' )
											->alias ( 'grafic_formatge_2_valors_serie_10', 'Sèrie període 10' )
											
											->alias ( 'grafic_formatge_2_nom_subvalors', 'Noms categories' )
											->alias ( 'grafic_formatge_2_relacio_subvalors', 'Relació donut/formatge' )
											
											->alias ( 'grafic_formatge_2_subvalors_serie_1', 'Subsèries període 1' )
											->alias ( 'grafic_formatge_2_subvalors_serie_2', 'Subsèries període 2' )
											->alias ( 'grafic_formatge_2_subvalors_serie_3', 'Subsèries període 3' )
											->alias ( 'grafic_formatge_2_subvalors_serie_4', 'Subsèries període 4' )
											->alias ( 'grafic_formatge_2_subvalors_serie_5', 'Subsèries període 5' )
											->alias ( 'grafic_formatge_2_subvalors_serie_6', 'Subsèries període 6' )
											->alias ( 'grafic_formatge_2_subvalors_serie_7', 'Subsèries període 7' )
											->alias ( 'grafic_formatge_2_subvalors_serie_8', 'Subsèries període 8' )
											->alias ( 'grafic_formatge_2_subvalors_serie_9', 'Subsèries període 9' )
											->alias ( 'grafic_formatge_2_subvalors_serie_10', 'Subsèries període 10' )
											
											->alias ( 'grafic_formatge_2_ajuda', 'Ajuda' )
											->alias ( 'grafic_formatge_2_files', 'Files' )
											->alias ( 'grafic_formatge_2_columnes', 'Columnes' )
											->alias ( 'grafic_formatge_2_posicio_x', 'Posició x' )
											->alias ( 'grafic_formatge_2_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_donut_titol', 'Títol' )
											->alias ( 'grafic_donut_tipus', 'Tipus' )
											->alias ( 'grafic_donut_tipus_valor', 'Tipus valor' )
											->alias ( 'grafic_donut_colors', 'Colors del gràfic' )
											->alias ( 'grafic_donut_nombre_decimals', 'Nombre de decimals' )
											->alias ( 'grafic_donut_doble', 'Disposició' )
											->alias ( 'grafic_donut_titol_primari', 'Títol (gràfic simple/esquerre)' )
											->alias ( 'grafic_donut_noms', 'Noms categories' )
											->alias ( 'grafic_donut_valors', 'Valors' )
											->alias ( 'grafic_donut_titol_secundari', 'Títol (gràfic dreta)' )
											->alias ( 'grafic_donut_noms_secundari', 'Noms categories' )
											->alias ( 'grafic_donut_valors_secundari', 'Valors' )
											->alias ( 'grafic_donut_periode_inici', 'Any període inicial' )
											->alias ( 'grafic_donut_periodes', 'Períodes' )
											->alias ( 'grafic_donut_valors_serie_1', 'Sèrie període 1' )
											->alias ( 'grafic_donut_valors_serie_2', 'Sèrie període 2' )
											->alias ( 'grafic_donut_valors_serie_3', 'Sèrie període 3' )
											->alias ( 'grafic_donut_valors_serie_4', 'Sèrie període 4' )
											->alias ( 'grafic_donut_valors_serie_5', 'Sèrie període 5' )
											->alias ( 'grafic_donut_valors_serie_6', 'Sèrie període 6' )
											->alias ( 'grafic_donut_valors_serie_7', 'Sèrie període 7' )
											->alias ( 'grafic_donut_valors_serie_8', 'Sèrie període 8' )
											->alias ( 'grafic_donut_valors_serie_9', 'Sèrie període 9' )
											->alias ( 'grafic_donut_valors_serie_10', 'Sèrie període 10' )
											->alias ( 'grafic_donut_etiqueta_totals', 'Etiqueta totals ponderats períodes' )
											->alias ( 'grafic_donut_totals', 'Totals ponderats períodes' )
											->alias ( 'grafic_donut_selector_1_titol', 'Títol' )
											->alias ( 'grafic_donut_selector_1_anidat', 'Anidat' )
											->alias ( 'grafic_donut_selector_1_comparador', 'Comparador' )
											->alias ( 'grafic_donut_selector_1_noms_opcio', 'Noms opcions' )
											->alias ( 'grafic_donut_selector_1_categories_noves', 'Categories noves' )
											->alias ( 'grafic_donut_selector_1_valors', 'Valors opcions' )
											->alias ( 'grafic_donut_selector_1_totals', 'Totals ponderats' )
											
											->alias ( 'grafic_donut_selector_2_titol', 'Títol' )
											->alias ( 'grafic_donut_selector_2_noms_opcio', 'Noms opcions' )
											->alias ( 'grafic_donut_selector_2_categories_noves', 'Categories noves' )
											->alias ( 'grafic_donut_selector_2_valors', 'Valors opcions' )
											->alias ( 'grafic_donut_selector_2_totals', 'Totals ponderats' )
											
											->alias ( 'grafic_donut_ajuda', 'Ajuda' )
											->alias ( 'grafic_donut_files', 'Files' )
											->alias ( 'grafic_donut_columnes', 'Columnes' )
											->alias ( 'grafic_donut_posicio_x', 'Posició x' )
											->alias ( 'grafic_donut_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_apilat_titol', 'Títol' )
											->alias ( 'grafic_apilat_ajuda', 'Ajuda' )
											->alias ( 'grafic_apilat_files', 'Files' )
											->alias ( 'grafic_apilat_columnes', 'Columnes' )
											->alias ( 'grafic_apilat_posicio_x', 'Posició x' )
											->alias ( 'grafic_apilat_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_combinat_titol', 'Títol' )
											->alias ( 'grafic_combinat_llegenda', 'Posició de la llegenda' )
											->alias ( 'grafic_combinat_colors', 'Colors del gràfic' )
											->alias ( 'grafic_combinat_camp_temporal', 'Temporal' )
											->alias ( 'grafic_combinat_tipus', 'Tipus (No temporal/mensual)' )
											->alias ( 'grafic_combinat_etiqueta_integrada', 'Etiqueta integrada' )
											->alias ( 'grafic_combinat_tipus_trimestres', 'Tipus (Trimestral)' )
											->alias ( 'grafic_combinat_tipus_anys', 'Tipus (anual)' )
											->alias ( 'grafic_combinat_any_inici', 'Any inici sèries' )
											->alias ( 'grafic_combinat_tipus_de_valor', 'Tipus de valor' )
											
											->alias ( 'grafic_combinat_valor_max', 'Valor màxim' )
											->alias ( 'grafic_combinat_valor_min', 'Valor mínim' )
											->alias ( 'grafic_combinat_escala', 'Escala eix Y' )
											->alias ( 'grafic_combinat_eix_x', 'Escala eix X (Gràfic dispersió)' )
											
											->alias ( 'grafic_combinat_nom_categories', 'Noms eix X (No temporal/mensual)' )
											->alias ( 'grafic_combinat_nom_categories_trimestres', 'Noms eix X (Trimestral)' )
											->alias ( 'grafic_combinat_nom_categories_anys', 'Noms eix X (Anual)' )
											->alias ( 'grafic_combinat_nom_series', 'Noms sèries' )
											->alias ( 'grafic_combinat_serie_1_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_serie_1', 'Valors sèrie 1 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_serie_1_trimestres', 'Valors sèrie 1 (Trimestral)' )
											->alias ( 'grafic_combinat_serie_1_anys', 'Valors sèrie 1 (Anual)' )
											->alias ( 'grafic_combinat_serie_1_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_serie_2_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_serie_2', 'Valors sèrie 2 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_serie_2_trimestres', 'Valors sèrie 2 (Trimestral)' )
											->alias ( 'grafic_combinat_serie_2_anys', 'Valors sèrie 2 (Anual)' )
											->alias ( 'grafic_combinat_serie_2_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_serie_3_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_serie_3', 'Valors sèrie 3 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_serie_3_trimestres', 'Valors sèrie 3 (Trimestral)' )
											->alias ( 'grafic_combinat_serie_3_anys', 'Valors sèrie 3 (Anual)' )
											->alias ( 'grafic_combinat_serie_3_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_serie_4_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_serie_4', 'Valors sèrie 4 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_serie_4_trimestres', 'Valors sèrie 4 (Trimestral)' )
											->alias ( 'grafic_combinat_serie_4_anys', 'Valors sèrie 4 (Anual)' )
											->alias ( 'grafic_combinat_serie_4_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_serie_5_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_serie_5', 'Valors sèrie 5 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_serie_5_trimestres', 'Valors sèrie 5 (Trimestral)' )
											->alias ( 'grafic_combinat_serie_5_anys', 'Valors sèrie 5 (Anual)' )
											->alias ( 'grafic_combinat_serie_5_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_nom_valors_linia', 'Apilat amb línia (No temporal/mensual)' )
											->alias ( 'grafic_combinat_nom_valors_linia_trimestres', 'Apilat amb línia (Trimestral)' )
											->alias ( 'grafic_combinat_nom_valors_linia_anys', 'Apilat amb línia (Anual)' )
											->alias ( 'grafic_combinat_valors_linia', 'Valors línia apilat' )
											
											->alias ( 'grafic_combinat_selector_1_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_selector_1_anidat', 'Anidat' )
											->alias ( 'grafic_combinat_selector_1_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_selector_1_noms_series_1', 'Noms sèries' )
											->alias ( 'grafic_combinat_selector_1_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_selector_1_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_selector_1_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_selector_1_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_selector_2_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_selector_2_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_selector_2_noms_series_2', 'Noms sèries' )
											->alias ( 'grafic_combinat_selector_2_series_noves', 'Sèries noves' )
											->alias ( 'grafic_combinat_selector_2_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_selector_2_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_selector_2_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_selector_2_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_selector_3_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_selector_3_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_selector_3_noms_series_3', 'Noms sèries' )
											->alias ( 'grafic_combinat_selector_3_series_noves', 'Sèries noves' )
											->alias ( 'grafic_combinat_selector_3_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_selector_3_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_selector_3_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_selector_3_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_ajuda', 'Ajuda' )
											->alias ( 'grafic_combinat_files', 'Files' )
											->alias ( 'grafic_combinat_columnes', 'Columnes' )
											->alias ( 'grafic_combinat_posicio_x', 'Posició x' )
											->alias ( 'grafic_combinat_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_combinat_2_titol', 'Títol' )
											->alias ( 'grafic_combinat_2_llegenda', 'Posició de la llegenda' )
											->alias ( 'grafic_combinat_2_colors', 'Colors del gràfic' )
											->alias ( 'grafic_combinat_2_camp_temporal', 'Temporal' )
											->alias ( 'grafic_combinat_2_tipus', 'Tipus (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_etiqueta_integrada', 'Etiqueta integrada' )
											->alias ( 'grafic_combinat_2_tipus_trimestres', 'Tipus (Trimestral)' )
											->alias ( 'grafic_combinat_2_tipus_anys', 'Tipus (anual)' )
											->alias ( 'grafic_combinat_2_any_inici', 'Any inici sèries' )
											->alias ( 'grafic_combinat_2_tipus_de_valor', 'Tipus de valor' )
											
											->alias ( 'grafic_combinat_2_valor_max', 'Valor màxim' )
											->alias ( 'grafic_combinat_2_valor_min', 'Valor mínim' )
											->alias ( 'grafic_combinat_2_valor_escala', 'Escala eix Y' )
											->alias ( 'grafic_combinat_2_eix_x', 'Escala eix X (Gràfic dispersió)' )
											
											->alias ( 'grafic_combinat_2_nom_categories', 'Noms eix X (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_nom_categories_trimestres', 'Noms eix X (Trimestral)' )
											->alias ( 'grafic_combinat_2_nom_categories_anys', 'Noms eix X (Anual)' )
											->alias ( 'grafic_combinat_2_nom_series', 'Noms sèries' )
											->alias ( 'grafic_combinat_2_serie_1_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_2_serie_1', 'Valors sèrie 1 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_serie_1_trimestres', 'Valors sèrie 1 (Trimestral)' )
											->alias ( 'grafic_combinat_2_serie_1_anys', 'Valors sèrie 1 (Anual)' )
											->alias ( 'grafic_combinat_2_serie_1_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_2_serie_2_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_2_serie_2', 'Valors sèrie 2 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_serie_2_trimestres', 'Valors sèrie 2 (Trimestral)' )
											->alias ( 'grafic_combinat_2_serie_2_anys', 'Valors sèrie 2 (Anual)' )
											->alias ( 'grafic_combinat_2_serie_2_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_2_serie_3_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_2_serie_3', 'Valors sèrie 3 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_serie_3_trimestres', 'Valors sèrie 3 (Trimestral)' )
											->alias ( 'grafic_combinat_2_serie_3_anys', 'Valors sèrie 3 (Anual)' )
											->alias ( 'grafic_combinat_2_serie_3_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_2_serie_4_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_2_serie_4', 'Valors sèrie 4 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_serie_4_trimestres', 'Valors sèrie 4 (Trimestral)' )
											->alias ( 'grafic_combinat_2_serie_4_anys', 'Valors sèrie 4 (Anual)' )
											->alias ( 'grafic_combinat_2_serie_4_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_2_serie_5_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_2_serie_5', 'Valors sèrie 5 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_serie_5_trimestres', 'Valors sèrie 5 (Trimestral)' )
											->alias ( 'grafic_combinat_2_serie_5_anys', 'Valors sèrie 5 (Anual)' )
											->alias ( 'grafic_combinat_2_serie_5_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_2_nom_valors_linia', 'Apilat amb línia (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_nom_valors_linia_trimestres', 'Apilat amb línia (Trimestral)' )
											->alias ( 'grafic_combinat_2_nom_valors_linia_anys', 'Apilat amb línia (Anual)' )
											->alias ( 'grafic_combinat_2_valors_linia', 'Valors línia apilat' )
											
											->alias ( 'grafic_combinat_2_selector_1_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_2_selector_1_anidat', 'Anidat' )
											->alias ( 'grafic_combinat_2_selector_1_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_2_selector_1_noms_series_1', 'Noms sèries' )
											->alias ( 'grafic_combinat_2_selector_1_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_selector_1_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_2_selector_1_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_2_selector_1_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_2_selector_2_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_2_selector_2_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_2_selector_2_noms_series_2', 'Noms sèries' )
											->alias ( 'grafic_combinat_2_selector_2_series_noves', 'Sèries noves' )
											->alias ( 'grafic_combinat_2_selector_2_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_selector_2_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_2_selector_2_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_2_selector_2_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_2_selector_3_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_2_selector_3_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_2_selector_3_noms_series_3', 'Noms sèries' )
											->alias ( 'grafic_combinat_2_selector_3_series_noves', 'Sèries noves' )
											->alias ( 'grafic_combinat_2_selector_3_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_2_selector_3_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_2_selector_3_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_2_selector_3_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_2_ajuda', 'Ajuda' )
											->alias ( 'grafic_combinat_2_files', 'Files' )
											->alias ( 'grafic_combinat_2_columnes', 'Columnes' )
											->alias ( 'grafic_combinat_2_posicio_x', 'Posició x' )
											->alias ( 'grafic_combinat_2_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_combinat_3_titol', 'Títol' )
											->alias ( 'grafic_combinat_3_llegenda', 'Posició de la llegenda' )
											->alias ( 'grafic_combinat_3_colors', 'Colors del gràfic' )
											->alias ( 'grafic_combinat_titol_eix_x', 'Títol eix X (Dispersió)' )
											->alias ( 'grafic_combinat_titol_eix_y', 'Títol eix Y (Dispersió)' )
											->alias ( 'grafic_combinat_2_titol_eix_x', 'Títol eix X (Dispersió)' )
											->alias ( 'grafic_combinat_2_titol_eix_y', 'Títol eix Y (Dispersió)' )
											->alias ( 'grafic_combinat_3_titol_eix_x', 'Títol eix X (Dispersió)' )
											->alias ( 'grafic_combinat_3_titol_eix_y', 'Títol eix Y (Dispersió)' )
											
											->alias ( 'grafic_combinat_3_camp_temporal', 'Temporal' )
											->alias ( 'grafic_combinat_3_tipus', 'Tipus (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_etiqueta_integrada', 'Etiqueta integrada' )
											->alias ( 'grafic_combinat_3_tipus_trimestres', 'Tipus (Trimestral)' )
											->alias ( 'grafic_combinat_3_tipus_anys', 'Tipus (anual)' )
											->alias ( 'grafic_combinat_3_any_inici', 'Any inici sèries' )
											->alias ( 'grafic_combinat_3_tipus_de_valor', 'Tipus de valor' )
											
											->alias ( 'grafic_combinat_3_valor_max', 'Valor màxim' )
											->alias ( 'grafic_combinat_3_valor_min', 'Valor mínim' )
											->alias ( 'grafic_combinat_3_valor_escala', 'Escala eix Y' )
											->alias ( 'grafic_combinat_3_eix_x', 'Escala eix X (Gràfic dispersió)' )
											
											->alias ( 'grafic_combinat_3_nom_categories', 'Noms eix X (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_nom_categories_trimestres', 'Noms eix X (Trimestral)' )
											->alias ( 'grafic_combinat_3_nom_categories_anys', 'Noms eix X (Anual)' )
											->alias ( 'grafic_combinat_3_nom_series', 'Noms sèries' )
											->alias ( 'grafic_combinat_3_serie_1_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_3_serie_1', 'Valors sèrie 1 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_serie_1_trimestres', 'Valors sèrie 1 (Trimestral)' )
											->alias ( 'grafic_combinat_3_serie_1_anys', 'Valors sèrie 1 (Anual)' )
											->alias ( 'grafic_combinat_3_serie_1_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_3_serie_2_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_3_serie_2', 'Valors sèrie 2 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_serie_2_trimestres', 'Valors sèrie 2 (Trimestral)' )
											->alias ( 'grafic_combinat_3_serie_2_anys', 'Valors sèrie 2 (Anual)' )
											->alias ( 'grafic_combinat_3_serie_2_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_3_serie_3_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_3_serie_3', 'Valors sèrie 3 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_serie_3_trimestres', 'Valors sèrie 3 (Trimestral)' )
											->alias ( 'grafic_combinat_3_serie_3_anys', 'Valors sèrie 3 (Anual)' )
											->alias ( 'grafic_combinat_3_serie_3_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_3_serie_4_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_3_serie_4', 'Valors sèrie 4 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_serie_4_trimestres', 'Valors sèrie 4 (Trimestral)' )
											->alias ( 'grafic_combinat_3_serie_4_anys', 'Valors sèrie 4 (Anual)' )
											->alias ( 'grafic_combinat_3_serie_4_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_3_serie_5_tipus_de_valor', 'Tipus de valor' )
											->alias ( 'grafic_combinat_3_serie_5', 'Valors sèrie 5 (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_serie_5_trimestres', 'Valors sèrie 5 (Trimestral)' )
											->alias ( 'grafic_combinat_3_serie_5_anys', 'Valors sèrie 5 (Anual)' )
											->alias ( 'grafic_combinat_3_serie_5_anys_addicional', 'Info addicional anys' )
											->alias ( 'grafic_combinat_3_nom_valors_linia', 'Apilat amb línia (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_nom_valors_linia_trimestres', 'Apilat amb línia (Trimestral)' )
											->alias ( 'grafic_combinat_3_nom_valors_linia_anys', 'Apilat amb línia (Anual)' )
											->alias ( 'grafic_combinat_3_valors_linia', 'Valors línia apilat' )
											
											->alias ( 'grafic_combinat_3_selector_1_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_3_selector_1_anidat', 'Anidat' )
											->alias ( 'grafic_combinat_3_selector_1_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_3_selector_1_noms_series_1', 'Noms sèries' )
											->alias ( 'grafic_combinat_3_selector_1_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_selector_1_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_3_selector_1_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_3_selector_1_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_3_selector_2_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_3_selector_2_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_3_selector_2_noms_series_2', 'Noms sèries' )
											->alias ( 'grafic_combinat_3_selector_2_series_noves', 'Sèries noves' )
											->alias ( 'grafic_combinat_3_selector_2_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_selector_2_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_3_selector_2_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_3_selector_2_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_3_selector_3_titol', 'Títol del selector' )
											->alias ( 'grafic_combinat_3_selector_3_noms_series', 'Noms opcions' )
											->alias ( 'grafic_combinat_3_selector_3_noms_series_3', 'Noms sèries' )
											->alias ( 'grafic_combinat_3_selector_3_series_noves', 'Sèries noves' )
											->alias ( 'grafic_combinat_3_selector_3_valors_mesos', 'Valors opcions (No temporal/mensual)' )
											->alias ( 'grafic_combinat_3_selector_3_valors_trimestres', 'Valors opcions (Trimestral)' )
											->alias ( 'grafic_combinat_3_selector_3_valors_anys', 'Valors opcions (Anual)' )
											->alias ( 'grafic_combinat_3_selector_3_valors_anys_addicional', 'Info addicional anys' )
											
											->alias ( 'grafic_combinat_3_ajuda', 'Ajuda' )
											->alias ( 'grafic_combinat_3_files', 'Files' )
											->alias ( 'grafic_combinat_3_columnes', 'Columnes' )
											->alias ( 'grafic_combinat_3_posicio_x', 'Posició x' )
											->alias ( 'grafic_combinat_3_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_candeles_titol', 'Títol' )
											->alias ( 'grafic_candeles_ajuda', 'Ajuda' )
											->alias ( 'grafic_candeles_files', 'Files' )
											->alias ( 'grafic_candeles_columnes', 'Columnes' )
											->alias ( 'grafic_candeles_posicio_x', 'Posició x' )
											->alias ( 'grafic_candeles_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_rosa_titol', 'Títol' )
											->alias ( 'grafic_rosa_ajuda', 'Ajuda' )
											->alias ( 'grafic_rosa_files', 'Files' )
											->alias ( 'grafic_rosa_columnes', 'Columnes' )
											->alias ( 'grafic_rosa_posicio_x', 'Posició x' )
											->alias ( 'grafic_rosa_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_dispersio_titol', 'Títol' )
											->alias ( 'grafic_dispersio_ajuda', 'Ajuda' )
											->alias ( 'grafic_dispersio_files', 'Files' )
											->alias ( 'grafic_dispersio_columnes', 'Columnes' )
											->alias ( 'grafic_dispersio_posicio_x', 'Posició x' )
											->alias ( 'grafic_dispersio_posicio_y', 'Posició y' )
											
											->alias ( 'grafic_collocacio_titol', 'Títol' )
											->alias ( 'grafic_collocacio_ajuda', 'Ajuda' )
											->alias ( 'grafic_collocacio_files', 'Files' )
											->alias ( 'grafic_collocacio_columnes', 'Columnes' )
											->alias ( 'grafic_collocacio_posicio_x', 'Posició x' )
											->alias ( 'grafic_collocacio_posicio_y', 'Posició y' )
											
						->alias ( 'mapa_titol', 'Títol del mapa' )
						->alias ( 'mapa_europa_illes', 'Mapa' )
							->alias ( 'mapa_tipus', 'Taules CartoDB' )
							->alias ( 'mapa_mapes', 'Mapes CartoDB' )
								->alias ( 'mapa_latitud', 'Latitud' )
									->alias ( 'mapa_longitud', 'Longitud' )
										->alias ( 'mapa_zoom', 'Zoom' )
										->alias ( 'mapa_ajuda', 'Ajuda' )
										->alias ( 'mapa_selector_1_titol', 'Títol' )
										->alias ( 'mapa_selector_1_columna_bd', 'Columna CartoDB' )
										->alias ( 'mapa_selector_1_noms_opcions', 'Noms opcions' )
										->alias ( 'mapa_selector_1_valors_opcions', 'Valors d\'opcions' )
										//->alias ( 'mapa_selector_1_tipus_de_valor', 'Tipus de valor' )
										//->alias ( 'mapa_selector_1_ordre_valors', 'Ordre dels valors' )
										
										->alias ( 'mapa_selector_2_titol', 'Títol' )
										->alias ( 'mapa_selector_2_columna_bd', 'Columna CartoDB' )
										->alias ( 'mapa_selector_2_noms_opcions', 'Noms opcions' )
										->alias ( 'mapa_selector_2_valors_opcions', 'Valors d\'opcions' )
										//->alias ( 'mapa_selector_2_tipus_de_valor', 'Tipus de valor' )
										//->alias ( 'mapa_selector_2_ordre_valors', 'Ordre dels valors' )
										
										->alias ( 'mapa_selector_3_titol', 'Títol' )
										->alias ( 'mapa_selector_3_columna_bd', 'Columna CartoDB' )
										->alias ( 'mapa_selector_3_noms_opcions', 'Noms opcions' )
										->alias ( 'mapa_selector_3_valors_opcions', 'Valors d\'opcions' )
										//->alias ( 'mapa_selector_3_tipus_de_valor', 'Tipus de valor' )
										//->alias ( 'mapa_selector_3_ordre_valors', 'Ordre dels valors' )
										
											->alias ( 'mapa_files', 'Files' )
												->alias ( 'mapa_columnes', 'Columnes' )
													->alias ( 'mapa_x', 'Posició x' )
														->alias ( 'mapa_y', 'Posició y' )
											
	->alias ( 'plantilla', 'Imatge de la plantilla' );
	

$mysqliCrud->search(array('category_id','article_title'));
$mysqliCrud->hide(array('print','csv','excel'));

$mysqliCrud->cols(array('article_title','grup','category_id','article_date','activat','idioma','modificat_per'));

/*$mysqliCrud->colWith('plantilla', 150);*/

$mysqliCrud->colWith('article_title', 200);
$mysqliCrud->colWith('category_id', 100);
$mysqliCrud->colWith('article_date', 80);
$mysqliCrud->colWith('idioma', 80);
$mysqliCrud->colWith('grup', 120);
$mysqliCrud->colWith('activat', 30);
$mysqliCrud->colAlign('activat','center');
$mysqliCrud->colAlign('category_id','center');
$mysqliCrud->colAlign('article_date','center');
$mysqliCrud->colAlign('plantilla','center');
$mysqliCrud->colAlign('modificat_per','center');
$mysqliCrud->type ( 'nom_plantilla', 'selectbox', array (
		'' => '',
		'1' => 'Plantilla 1',
		'2' => 'Plantilla 2',
		'3' => 'Plantilla 3',
		'4' => 'Plantilla 4',
		'5' => 'Plantilla 5',
		'6' => 'Plantilla 6',
		'7' => 'Plantilla 7',
		'8' => 'Plantilla 8',
		'9' => 'Plantilla 9',
		'10' => 'Plantilla 10'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'cercle_color', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu',
		'taronja_invers' => 'Positiu invers',
		'gris_invers' => 'Negatiu invers'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'cercle_color_1', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu',
		'taronja_invers' => 'Positiu invers',
		'gris_invers' => 'Negatiu invers'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'cercle_color_2', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu',
		'taronja_invers' => 'Positiu invers',
		'gris_invers' => 'Negatiu invers'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'tecla_color_esquerre', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'tecla_color_dret', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'tecla_1_color_esquerre', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'tecla_1_color_dret', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'tecla_2_color_esquerre', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'tecla_2_color_dret', 'selectbox', array (
		'' => '',
		'ffa101' => 'Positiu',
		'cccccc' => 'Igual',
		'444444' => 'Negatiu'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );


$mysqliCrud->type ( 'grafic_linia_visualitzacio_mesos', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_linia_visualitzacio_trimestres', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_linia_visualitzacio_anys', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_linia_2_visualitzacio_mesos', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_linia_2_visualitzacio_trimestres', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_linia_2_visualitzacio_anys', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_tipus', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles',
		'7' => 'Dispersió'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_tipus_trimestres', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_tipus_anys', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_tipus', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles',
		'7' => 'Dispersió'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_tipus_trimestres', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles',
		'7' => 'Dispersió'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_tipus_anys', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles',
		'7' => 'Dispersió'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_tipus', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles',
		'7' => 'Dispersió'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_tipus_trimestres', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles',
		'7' => 'Dispersió'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_tipus_anys', 'selectbox', array (
		'0' => 'Línies',
		'1' => 'Columnes',
		'2' => 'Barres',
		'3' => 'Apilat',
		'4' => 'Columnes amb línia',
		'5' => 'Col·locació fixa',
		'6' => 'Candeles',
		'7' => 'Dispersió'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );
$mysqliCrud->type ( 'grafic_donut_tipus', 'selectbox', array (
		'0' => 'Formatge',
		'1' => 'Donut',
		'2' => 'Rosa',
		'3' => 'Piràmide'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_linia_2_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_serie_1_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_serie_2_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_serie_3_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_serie_4_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_serie_5_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_serie_1_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_serie_2_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_serie_3_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_serie_4_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_serie_5_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_serie_1_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_serie_2_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_serie_3_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_serie_4_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_serie_5_tipus_de_valor', 'selectbox', array (
		'' => '',
		'1' => 'Percentatge',
		'2' => 'Punts percentuals',
		'3' => 'Valor',
		'4' => 'Euros'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_donut_tipus_valor', 'selectbox', array (
		'' => '',
		'5' => 'Punts percentuals'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_donut_nombre_decimals', 'selectbox', array (
		'' => '',
		'1' => '1 decimal',
		'2' => '2 decimals'
), array (
		'value' => '1' // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'modificat_per', 'selectbox', array (
		'' => '',
		'ainaripoll' => 'Aina Ripoll',
		'alejandrocampos' => 'Alejandro Campos',
		'antoniriera' => 'Antoni Riera',
		'carlescanals' => 'Carles Canals',
		'cosmegarcias' => 'Cosme Garcias',
		'rebeccaalemany' => 'Rebecca Alemany',
		'estherdols' => 'Esther Dols',
		'aubamorey' => 'Auba Morey',
		'lenacañellas' => 'Lena Cañellas',
		'carlosgallego' => 'Carlos Gallego'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grup', 'selectbox', array (
		'' => '',
		'1' => 'Cicle econòmic',
		'2' => 'Eficiència',
		'3' => 'Flux de renda',
		'4' => 'Posició competitiva',
		'5' => 'Posició exportadora',
		'6' => 'Posició inversora',
		'7' => 'Massa crítica i capacitat de resiliència',
		'8' => 'Estructura i cicle de vida',
		'9' => 'Fonaments productius',
		'10' => 'Estratègia empresarial',
		'11' => 'Requeriments bàsics',
		'12' => 'Impulsors de l\'eficiència',
		'13' => 'Impulsors de la innovació',
		'14' => 'Determinants de sostenibilitat ambiental',
		'15' => 'Determinants de sostenibilitat social'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'situacio', 'selectbox', array (
		'' => '',
		'1' => 'Negativa',
		'2' => 'Igual',
		'3' => 'Positiva',
		'4' => 'n.d.'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'evolucio', 'selectbox', array (
		'' => '',
		'1' => 'Negativa',
		'2' => 'Igual',
		'3' => 'Positiva',
		'4' => 'n.d.'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'posicio', 'selectbox', array (
		'' => '',
		'1' => 'Negativa',
		'2' => 'Igual',
		'3' => 'Positiva',
		'4' => 'n.d.'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );



$mysqliCrud->type('article_title','text',array('class' => 'span6'));
$mysqliCrud->type('ordre_element','text',array('class' => 'span1'));
$mysqliCrud->type('periode_referencia','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_linia_titol','text',array('class' => 'span4'));

$mysqliCrud->type('grafic_linia_nom_linia_1','text',array('class' => 'span4'));
$mysqliCrud->type('grafic_linia_2_nom_linia_1','text',array('class' => 'span4'));

$mysqliCrud->type('grafic_linia_valor_max','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_linia_valor_min','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_linia_escala','text',array('class' => 'span1'));

$mysqliCrud->type('grafic_linia_2_valor_max','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_linia_2_valor_min','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_linia_2_escala','text',array('class' => 'span1'));

$mysqliCrud->type('grafic_combinat_valor_max','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_valor_min','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_escala','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_eix_x','text',array('class' => 'span1'));

$mysqliCrud->type('grafic_combinat_2_valor_max','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_2_valor_min','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_2_valor_escala','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_2_eix_x','text',array('class' => 'span1'));

$mysqliCrud->type('grafic_combinat_3_valor_max','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_3_valor_min','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_3_valor_escala','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_3_eix_x','text',array('class' => 'span1'));

$mysqliCrud->type('grafic_linia_2_titol','text',array('class' => 'span4'));
$mysqliCrud->type('grafic_linia_any_inici','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_linia_2_any_inici','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_any_inici','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_2_any_inici','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_combinat_3_any_inici','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_valor','text',array('class' => 'span6'));
$mysqliCrud->type('cercle_valor_1','text',array('class' => 'span6'));
$mysqliCrud->type('cercle_valor_2','text',array('class' => 'span6'));

$mysqliCrud->type('tecla_titol','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_component_esquerre','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_valor_esquerre','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_unitat_esquerre','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_component_dret','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_valor_dret','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_unitat_dret','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_periode','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_files','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_columnes','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_x','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_y','text',array('class' => 'span1'));

$mysqliCrud->type('tecla_1_titol','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_1_component_esquerre','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_1_valor_esquerre','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_1_unitat_esquerre','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_1_component_dret','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_1_valor_dret','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_1_unitat_dret','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_1_periode','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_1_files','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_1_columnes','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_1_x','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_1_y','text',array('class' => 'span1'));

$mysqliCrud->type('tecla_2_titol','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_2_component_esquerre','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_2_valor_esquerre','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_2_unitat_esquerre','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_2_component_dret','text',array('class' => 'span6'));
$mysqliCrud->type('tecla_2_valor_dret','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_2_unitat_dret','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_2_periode','text',array('class' => 'span3'));
$mysqliCrud->type('tecla_2_files','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_2_columnes','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_2_x','text',array('class' => 'span1'));
$mysqliCrud->type('tecla_2_y','text',array('class' => 'span1'));

$mysqliCrud->type('cercle_titol','text',array('class' => 'span6'));
$mysqliCrud->type('cercle_titol_1','text',array('class' => 'span6'));
$mysqliCrud->type('cercle_titol_2','text',array('class' => 'span6'));
$mysqliCrud->type('cercle_periode','text',array('class' => 'span6'));
$mysqliCrud->type('cercle_periode_1','text',array('class' => 'span6'));
$mysqliCrud->type('cercle_periode_2','text',array('class' => 'span6'));
$mysqliCrud->type('cercle_files','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_files_1','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_files_2','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_columnes','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_columnes_1','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_columnes_2','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_x','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_x_1','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_x_2','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_y','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_y_1','text',array('class' => 'span1'));
$mysqliCrud->type('cercle_y_2','text',array('class' => 'span1'));
$mysqliCrud->type('plantilla', 'image', dirname ( __FILE__ ) . '/source/media/images', 'large', 800, 1100 );
$mysqliCrud->type('image', 'image', dirname ( __FILE__ ) . '/source/media/images', 'large', 500, 700 );
$mysqliCrud->type('article_summary','editor');
$mysqliCrud->type('text_horitzontal','editor');
$mysqliCrud->type('text_horitzontal_taula_1','editor');
$mysqliCrud->type('text_horitzontal_taula_2','editor');
$mysqliCrud->type('text_horitzontal_taula_3','editor');

$mysqliCrud->type('taula_1','editor');
$mysqliCrud->type('taula_1_taula_1','editor');
$mysqliCrud->type('taula_1_taula_2','editor');
$mysqliCrud->type('taula_1_taula_3','editor');

$mysqliCrud->type('taula_2','editor');
$mysqliCrud->type('taula_2_taula_1','editor');
$mysqliCrud->type('taula_2_taula_2','editor');
$mysqliCrud->type('taula_2_taula_3','editor');
$mysqliCrud->type('cercle_ajuda','editor');
$mysqliCrud->type('cercle_ajuda_1','editor');
$mysqliCrud->type('cercle_ajuda_2','editor');
$mysqliCrud->type('text_horitzontal_ajuda','editor');
$mysqliCrud->type('taula_1_ajuda','editor');
$mysqliCrud->type('taula_2_ajuda','editor');
$mysqliCrud->type('accelerador_ajuda','editor');
$mysqliCrud->type('accelerador_ajuda_2','editor');
$mysqliCrud->type('accelerador_ajuda_3','editor');
$mysqliCrud->type('grafic_formatge_ajuda','editor');
$mysqliCrud->type('grafic_formatge_2_ajuda','editor');
$mysqliCrud->type('grafic_apilat_ajuda','editor');
$mysqliCrud->type('grafic_donut_ajuda','editor');
$mysqliCrud->type('grafic_combinat_ajuda','editor');
$mysqliCrud->type('grafic_combinat_2_ajuda','editor');
$mysqliCrud->type('grafic_combinat_3_ajuda','editor');
$mysqliCrud->type('grafic_candeles_ajuda','editor');
$mysqliCrud->type('grafic_rosa_ajuda','editor');
$mysqliCrud->type('grafic_dispersio_ajuda','editor');
$mysqliCrud->type('grafic_collocacio_ajuda','editor');
$mysqliCrud->type('grafic_linia_ajuda','editor');
$mysqliCrud->type('grafic_linia_2_ajuda','editor');
$mysqliCrud->type('grafic_apilat_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_titol_primari','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_noms','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_titol_secundari','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_noms_secundari','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_donut_periode_inici','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_donut_periodes','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_4','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_5','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_6','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_7','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_8','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_9','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_valors_serie_10','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_etiqueta_totals','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_donut_totals','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_donut_selector_1_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_selector_1_noms_opcio','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_selector_1_categories_noves','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_selector_1_valors', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_donut_selector_1_totals', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_donut_selector_2_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_selector_2_noms_opcio','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_selector_2_categories_noves','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_donut_selector_2_valors', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_donut_selector_2_totals', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_donut_valors_secundari','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_titol','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_combinat_nom_categories','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_nom_categories_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_nom_categories_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_nom_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_1_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_1_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_2_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_2_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_3_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_3_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_4','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_4_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_4_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_5','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_5_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_serie_5_anys','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_combinat_serie_1_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_serie_2_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_serie_3_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_serie_4_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_serie_5_anys_addicional','editor',array('height' => '200'));

$mysqliCrud->type('grafic_combinat_2_serie_1_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_2_serie_2_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_2_serie_3_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_2_serie_4_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_2_serie_5_anys_addicional','editor',array('height' => '200'));

$mysqliCrud->type('grafic_combinat_3_serie_1_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_3_serie_2_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_3_serie_3_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_3_serie_4_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_3_serie_5_anys_addicional','editor',array('height' => '200'));

$mysqliCrud->type('grafic_combinat_valors_linia','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_combinat_selector_1_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_selector_1_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_selector_1_noms_series_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_selector_1_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_selector_1_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_selector_1_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_combinat_selector_2_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_selector_2_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_selector_2_noms_series_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_selector_2_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_selector_2_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_selector_2_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_combinat_selector_3_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_selector_3_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_selector_3_noms_series_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_selector_3_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_selector_3_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_selector_3_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_combinat_selector_1_valors_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_selector_2_valors_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_selector_3_valors_anys_addicional','editor',array('height' => '200'));

$mysqliCrud->type('grafic_combinat_2_selector_1_valors_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_2_selector_2_valors_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_2_selector_3_valors_anys_addicional','editor',array('height' => '200'));

$mysqliCrud->type('grafic_combinat_3_selector_1_valors_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_3_selector_2_valors_anys_addicional','editor',array('height' => '200'));
$mysqliCrud->type('grafic_combinat_3_selector_3_valors_anys_addicional','editor',array('height' => '200'));

$mysqliCrud->type('grafic_combinat_2_nom_categories','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_nom_categories_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_nom_categories_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_nom_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_1_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_1_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_2_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_2_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_3_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_3_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_4','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_4_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_4_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_5','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_5_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_serie_5_anys','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_combinat_2_valors_linia','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_combinat_2_selector_1_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_2_selector_1_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_selector_1_noms_series_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_selector_1_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_2_selector_1_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_2_selector_1_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_combinat_2_selector_2_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_2_selector_2_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_selector_2_noms_series_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_selector_2_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_2_selector_2_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_2_selector_2_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_combinat_2_selector_3_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_2_selector_3_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_selector_3_noms_series_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_2_selector_3_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_2_selector_3_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_2_selector_3_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );



$mysqliCrud->type('grafic_combinat_3_nom_categories','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_nom_categories_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_nom_categories_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_nom_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_1_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_1_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_2_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_2_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_3_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_3_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_4','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_4_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_4_anys','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_5','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_5_trimestres','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_serie_5_anys','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_combinat_3_valors_linia','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_combinat_3_selector_1_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_3_selector_1_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_selector_1_noms_series_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_selector_1_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_3_selector_1_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_3_selector_1_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_combinat_3_selector_2_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_3_selector_2_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_selector_2_noms_series_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_selector_2_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_3_selector_2_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_3_selector_2_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_combinat_3_selector_3_titol','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_3_selector_3_noms_series','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_selector_3_noms_series_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_combinat_3_selector_3_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_3_selector_3_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type('grafic_combinat_3_selector_3_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('grafic_formatge_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_candeles_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_rosa_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_dispersio_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_collocacio_titol','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_nom_valors','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_periodes','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_periode_inici','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_formatge_valors_serie_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_4','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_5','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_6','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_7','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_8','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_9','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_valors_serie_10','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_formatge_nom_subvalors','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_relacio_subvalors','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_4','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_5','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_6','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_7','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_8','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_9','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_subvalors_serie_10','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_formatge_2_nom_valors','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_periodes','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_periode_inici','text',array('class' => 'span1'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_4','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_5','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_6','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_7','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_8','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_9','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_valors_serie_10','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_formatge_2_nom_subvalors','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_relacio_subvalors','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_1','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_2','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_3','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_4','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_5','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_6','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_7','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_8','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_9','text',array('class' => 'span6'));
$mysqliCrud->type('grafic_formatge_2_subvalors_serie_10','text',array('class' => 'span6'));

$mysqliCrud->type ( 'activat', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );
$mysqliCrud->type ( 'afegir_alerta', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );
$mysqliCrud->type ( 'grafic_linia_llegenda', 'radio', array (
		'0' => 'Superior dreta',
		'1' => 'Inferior dreta',
		'2' => 'Superior esquerra',
		'3' => 'Inferior esquerra',
		'5' => 'Interior dreta',
		'6' => 'Interior esquerra',
		'4' => 'Deshabilitada',
), array (
		'value' => '0' // default value
) );
$mysqliCrud->type ( 'grafic_linia_2_llegenda', 'radio', array (
		'0' => 'Superior dreta',
		'1' => 'Inferior dreta',
		'2' => 'Superior esquerra',
		'3' => 'Inferior esquerra',
		'5' => 'Interior dreta',
		'6' => 'Interior esquerra',
		'4' => 'Deshabilitada'
), array (
		'value' => '0' // default value
) );
$mysqliCrud->type ( 'grafic_combinat_llegenda', 'radio', array (
		'0' => 'Superior dreta',
		'1' => 'Inferior dreta',
		'2' => 'Superior esquerra',
		'3' => 'Inferior esquerra',
		'5' => 'Interior dreta',
		'6' => 'Interior esquerra',
		'4' => 'Deshabilitada'
), array (
		'value' => '0' // default value
) );
$mysqliCrud->type ( 'grafic_combinat_2_llegenda', 'radio', array (
		'0' => 'Superior dreta',
		'1' => 'Inferior dreta',
		'2' => 'Superior esquerra',
		'3' => 'Inferior esquerra',
		'5' => 'Interior dreta',
		'6' => 'Interior esquerra',
		'4' => 'Deshabilitada'
), array (
		'value' => '0' // default value
) );
$mysqliCrud->type ( 'grafic_combinat_3_llegenda', 'radio', array (
		'0' => 'Superior dreta',
		'1' => 'Inferior dreta',
		'2' => 'Superior esquerra',
		'3' => 'Inferior esquerra',
		'5' => 'Interior dreta',
		'6' => 'Interior esquerra',
		'4' => 'Deshabilitada'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_colors', 'selectbox', array (
		'' => '',
		'1' => 'De taronja a gris',
		'2' => 'De gris a taronja'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_donut_colors', 'selectbox', array (
		'' => '',
		'1' => 'De taronja a gris',
		'2' => 'De gris a taronja'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_2_colors', 'selectbox', array (
		'' => '',
		'1' => 'De taronja a gris',
		'2' => 'De gris a taronja'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_3_colors', 'selectbox', array (
		'' => '',
		'1' => 'De taronja a gris',
		'2' => 'De gris a taronja'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_etiqueta_integrada', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_2_etiqueta_integrada', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );
$mysqliCrud->type ( 'grafic_combinat_3_etiqueta_integrada', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'idioma', 'selectbox', array (
		'' => '',
		'1' => 'Català',
		'2' => 'Castellà'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->type ( 'grafic_combinat_camp_temporal', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_nom_valors_linia', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_nom_valors_linia_trimestres', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_selector_1_anidat', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_nom_valors_linia_anys', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );


$mysqliCrud->type ( 'grafic_combinat_selector_2_series_noves', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_selector_3_series_noves', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_2_camp_temporal', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_2_nom_valors_linia', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_2_nom_valors_linia_trimestres', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_2_selector_1_anidat', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_2_nom_valors_linia_anys', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );


$mysqliCrud->type ( 'grafic_combinat_2_selector_2_series_noves', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_2_selector_3_series_noves', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );




$mysqliCrud->type ( 'grafic_combinat_3_camp_temporal', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_3_nom_valors_linia', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_3_nom_valors_linia_trimestres', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_3_selector_1_anidat', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_3_nom_valors_linia_anys', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );


$mysqliCrud->type ( 'grafic_combinat_3_selector_2_series_noves', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_combinat_3_selector_3_series_noves', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );
$mysqliCrud->type ( 'grafic_donut_selector_1_anidat', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'grafic_donut_selector_1_comparador', 'radio', array (
		'0' => 'No',
		'1' => 'Sí'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'mapa_europa_illes', 'radio', array (
		'0' => 'Europa',
		'1' => 'Balears',
		'2' => 'Espanya'
), array (
		'value' => '0' // default value
) );

/*$mysqliCrud->type ( 'mapa_selector_1_tipus_de_valor', 'radio', array (
		'0' => 'Interval',
		'1' => 'Catgerories'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'mapa_selector_2_tipus_de_valor', 'radio', array (
		'0' => 'Interval',
		'1' => 'Catgerories'
), array (
		'value' => '0' // default value
) );

$mysqliCrud->type ( 'mapa_selector_3_tipus_de_valor', 'radio', array (
		'0' => 'Interval',
		'1' => 'Catgerories'
), array (
		'value' => '0' // default value
) );*/

$mysqliCrud->type ( 'mapa_selector_1_ordre_valors', 'radio', array (
		'0' => 'Descendent',
		'1' => 'Ascendent'
), array (
		'value' => '1' // default value
) );

$mysqliCrud->type ( 'mapa_selector_2_ordre_valors', 'radio', array (
		'0' => 'Descendent',
		'1' => 'Ascendent'
), array (
		'value' => '1' // default value
) );

$mysqliCrud->type ( 'mapa_selector_3_ordre_valors', 'radio', array (
		'0' => 'Descendent',
		'1' => 'Ascendent'
), array (
		'value' => '1' // default value
) );

$mysqliCrud->type ( 'grafic_donut_doble', 'radio', array (
		'0' => 'Simple',
		'1' => 'Doble'
), array (
		'value' => '0' // default value
) );


$mysqliCrud->type('accelerador_valors','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_periodes','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_valors_2','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_periodes_2','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_valors_3','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_periodes_3','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_titol','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_titol_2','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_titol_3','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_minim_3','text',array('class' => 'span3'));
$mysqliCrud->type('accelerador_maxim_3','text',array('class' => 'span3'));
$mysqliCrud->type('accelerador_valor_3','text',array('class' => 'span3'));
$mysqliCrud->type('accelerador_selector_titol','text',array('class' => 'span3'));
$mysqliCrud->type('accelerador_selector_titol_2','text',array('class' => 'span3'));
$mysqliCrud->type('accelerador_selector_titol_3','text',array('class' => 'span3'));
$mysqliCrud->type('accelerador_selector_noms','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_selector_noms_2','text',array('class' => 'span6'));
$mysqliCrud->type('accelerador_selector_noms_3','text',array('class' => 'span6'));

$mysqliCrud->type('peu','editor',array('height' => '200','value' => '© Fundació Impulsa Balears '));
$mysqliCrud->type ( 'grafic_linia_mesos_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_mesos_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_trimestres_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_trimestres_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_anys_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_anys_linia_1', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'grafic_linia_mesos_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_mesos_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_trimestres_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_trimestres_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_anys_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_anys_linia_2', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'grafic_linia_mesos_linia_3', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_mesos_linia_3', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_trimestres_linia_3', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_trimestres_linia_3', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_anys_linia_3', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_anys_linia_3', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'grafic_linia_mesos_linia_4', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_mesos_linia_4', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_trimestres_linia_4', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_trimestres_linia_4', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_anys_linia_4', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_valors_anys_linia_4', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'accelerador_selector_valors', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'accelerador_selector_valors_2', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'accelerador_selector_valors_3', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type ( 'selector_1_titol', 'text', array ('class' => 'span3') );
$mysqliCrud->type ( 'selector_1_linia_noms', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'selector_1_linia_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );	
$mysqliCrud->type ( 'selector_1_linia_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type ( 'selector_2_titol', 'text', array ('class' => 'span3') );
$mysqliCrud->type ( 'selector_2_linia_noms', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'selector_2_linia_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'selector_2_linia_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type ( 'selector_1_linia_1_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_1_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_1_valors_anys', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_2_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_2_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_2_valors_anys', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_3_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_3_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_3_valors_anys', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_4_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_4_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_1_linia_4_valors_anys', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'selector_2_linia_1_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_1_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_1_valors_anys', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_2_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_2_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_2_valors_anys', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_3_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_3_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_3_valors_anys', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_4_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_4_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_2_linia_4_valors_anys', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'selector_3_titol', 'text', array ('class' => 'span3') );
$mysqliCrud->type ( 'selector_3_linia_noms', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'selector_3_linia_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'selector_3_linia_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'selector_3_linia_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'grafic_linia_2_nom_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_mesos_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_valors_mesos_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_trimestres_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_valors_trimestres_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_anys_linia_1', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_valors_anys_linia_1', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'grafic_linia_2_nom_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_mesos_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_valors_mesos_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_trimestres_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_valors_trimestres_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_anys_linia_2', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_valors_anys_linia_2', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'grafic_linia_2_selector_1_titol', 'text', array ('class' => 'span3') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_noms', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type ( 'grafic_linia_2_selector_2_titol', 'text', array ('class' => 'span3') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_noms', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type ( 'grafic_linia_2_selector_1_titol', 'text', array ('class' => 'span3') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_1_nom', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_1_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_1_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_1_valors_anys', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_2_nom', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_2_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_2_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_1_linia_2_valors_anys', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'grafic_linia_2_selector_2_titol', 'text', array ('class' => 'span3') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_1_nom', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_1_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_1_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_1_valors_anys', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_2_nom', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_2_valors_mesos', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_2_valors_trimestres', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_2_linia_2_valors_anys', 'text', array ('class' => 'span6') );

$mysqliCrud->type ( 'grafic_linia_2_selector_3_titol', 'text', array ('class' => 'span3') );
$mysqliCrud->type ( 'grafic_linia_2_selector_3_linia_noms', 'text', array ('class' => 'span6') );
$mysqliCrud->type ( 'grafic_linia_2_selector_3_linia_valors_mesos', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'grafic_linia_2_selector_3_linia_valors_trimestres', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );
$mysqliCrud->type ( 'grafic_linia_2_selector_3_linia_valors_anys', 'textarea', array (
		'class' => 'span6',
		'style' => 'height:10em;'
) );

$mysqliCrud->type('mapa_titol','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_tipus','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_mapes','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_1_titol','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_1_columna_bd','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_1_noms_opcions','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_1_valors_opcions','text',array('class' => 'span6'));

$mysqliCrud->type('mapa_selector_2_titol','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_2_columna_bd','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_2_noms_opcions','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_2_valors_opcions','text',array('class' => 'span6'));

$mysqliCrud->type('mapa_selector_3_titol','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_3_columna_bd','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_3_noms_opcions','text',array('class' => 'span6'));
$mysqliCrud->type('mapa_selector_3_valors_opcions','text',array('class' => 'span6'));

$mysqliCrud->type('grafic_combinat_titol_eix_x','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_titol_eix_y','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_2_titol_eix_x','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_2_titol_eix_y','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_3_titol_eix_x','text',array('class' => 'span3'));
$mysqliCrud->type('grafic_combinat_3_titol_eix_y','text',array('class' => 'span3'));

$mysqliCrud->type ( 'mapa_zoom', 'radio', array (
		'3' => 'Europa petit',
		'4' => 'Europa gros',
		'8' => 'Balears petit',
		'9' => 'Balears gros',
		'5' => 'Espanya petit',
		'6' => 'Espanya gros'
), array (
		'value' => '3' // default value
) );
$mysqliCrud->type('mapa_ajuda','editor');

$mysqliCrud->type ( 'article_date', 'date', array (
		'data-format' => 'dd-MM-yyyy' // default value
) );

$mysqliCrud->type ( 'proxima_actualitzacio', 'date', array (
		'data-format' => 'dd-MM-yyyy' // default value
) );

$mysqliCrud->type ( 'data_modificacio_dades', 'date', array (
		'data-format' => 'dd-MM-yyyy' // default value
) );


$options = getCategories($mysqliCrud->getMysqli());
$mysqliCrud->type('category_id','selectbox',$options);


$mysqliCrud->validate('idioma','required');
$mysqliCrud->validate('equivalencia_idioma','required');
$mysqliCrud->validate('article_title','required');
$mysqliCrud->validate('ordre_element','required');
$mysqliCrud->validate('category_id','required');
$mysqliCrud->validate('modificat_per','required');
$mysqliCrud->validate('article_date','required');
$mysqliCrud->validate('data_modificacio_dades','required');
$mysqliCrud->validate('grup','required');


$mysqliCrud->order('article_title','acs');
$mysqliCrud->limit (15);

$html = $mysqliCrud->fetch ();

function getCategories(&$mysqli){
	$result  = $mysqli->query ( 'select id,category_name from categories' );
	//$categories = $result->fetch_all ( MYSQLI_ASSOC );
	$options = array();
	$options[''] = '';
	while ($v = $result->fetch_assoc()) {
		$options[$v['id']] = $v['category_name'];
	}

	return $options;
}

//////////////////////////////////////////////////////////////////

$crear_dash = $_GET['enviar_dash'];


	//print_r($_GET);
	

	$id_element = $_GET['key']['articles.id'];
	$tipus = $_GET['action'];

	
	$mysqli = new mysqli("localhost", "dbo609816589", "studiolum", "db609816589");
	
	$query_files = "SELECT id FROM articles";
	$result_files = $mysqli->query($query_files);
	$row_files = mysqli_fetch_array($result_files);
	$files_dash = array ();
	$inc = 0;
	while($row_files = $result_files->fetch_row()) {
	  $files_dash[$inc]=$row_files;
	  $inc++;
	}

	$query = "SELECT * FROM articles WHERE id=".$id_element;
	$result = $mysqli->query($query);
	
	$accelerador_selector = "";
	$accelerador_selector_2 = "";
	$accelerador_selector_3 = "";
	/* array numérico */
	$row = mysqli_fetch_array($result, MYSQLI_ASSOC);
	
	$idioma = $row["idioma"];

	if($row["cercle_files"] != ''){
		$contingut_cercle = 'warning';
	}else{
		$contingut_cercle = 'default';
	}
	if($row["cercle_files_1"] != ''){
		$contingut_cercle_1 = 'warning';
	}else{
		$contingut_cercle_1 = 'default';
	}
	if($row["cercle_files_2"] != ''){
		$contingut_cercle_2 = 'warning';
	}else{
		$contingut_cercle_2 = 'default';
	}
	if($row["tecla_files"] != ''){
		$contingut_tecla = 'warning';
	}else{
		$contingut_tecla = 'default';
	}
	if($row["tecla_1_files"] != ''){
		$contingut_tecla_1 = 'warning';
	}else{
		$contingut_tecla_1 = 'default';
	}
	if($row["tecla_2_files"] != ''){
		$contingut_tecla_2 = 'warning';
	}else{
		$contingut_tecla_2 = 'default';
	}
	if($row["text_horitzontal_files"] != ''){
		$contingut_text_horitzontal = 'warning';
	}else{
		$contingut_text_horitzontal = 'default';
	}
	if($row["taula_1_files"] != ''){
		$contingut_taula_1 = 'warning';
	}else{
		$contingut_taula_1 = 'default';
	}
	if($row["taula_2_files"] != ''){
		$contingut_taula_2 = 'warning';
	}else{
		$contingut_taula_2 = 'default';
	}
	if($row["accelerador_files"] != ''){
		$contingut_accelerador = 'warning';
	}else{
		$contingut_accelerador = 'default';
	}
	
	if($row["accelerador_files_2"] != ''){
		$contingut_accelerador_2 = 'warning';
	}else{
		$contingut_accelerador_2 = 'default';
	}
	
	if($row["accelerador_files_3"] != ''){
		$contingut_accelerador_3 = 'warning';
	}else{
		$contingut_accelerador_3 = 'default';
	}
	
	if ($row["accelerador_selector_titol"] != '') $accelerador_selector_titol = 'warning';
	else $accelerador_selector_titol = 'default';

	if ($row["accelerador_selector_titol_2"] != '') $accelerador_selector_titol_2 = 'warning';
	else $accelerador_selector_titol_2 = 'default';

	if ($row["accelerador_selector_titol_3"] != '') $accelerador_selector_titol_3 = 'warning';
	else $accelerador_selector_titol_3 = 'default';

	if ($row["accelerador_selector_noms"] != '') $accelerador_selector_noms = 'warning';
	else $accelerador_selector_noms = 'default';

	if ($row["accelerador_selector_noms_2"] != '') $accelerador_selector_noms_2 = 'warning';
	else $accelerador_selector_noms_2 = 'default';

	if ($row["accelerador_selector_noms_3"] != '') $accelerador_selector_noms_3 = 'warning';
	else $accelerador_selector_noms_3 = 'default';

	if ($row["accelerador_selector_valors"] != '') $accelerador_selector_valors = 'warning';
	else $accelerador_selector_valors = 'default';

	if ($row["accelerador_selector_valors_2"] != '') $accelerador_selector_valors_2 = 'warning';
	else $accelerador_selector_valors_2 = 'default';

	if ($row["accelerador_selector_valors_3"] != '') $accelerador_selector_valors_3 = 'warning';
	else $accelerador_selector_valors_3 = 'default';


	if ($row["accelerador_files"]=="4") $accelerador_selector = "readonly";

	if ($row["accelerador_files_2"]=="4") $accelerador_selector_2 = "readonly";

	if ($row["accelerador_files_3"]=="4") $accelerador_selector_3 = "readonly";
	
	if($row["grafic_linia_files"] != ''){
		$contingut_grafic_linia = 'warning';
	}else{
		$contingut_grafic_linia = 'default';
	}
	
	if($row["grafic_linia_2_files"] != ''){
		$contingut_grafic_linia_2 = 'warning';
	}else{
		$contingut_grafic_linia_2 = 'default';
	}
	
	if($row["grafic_linia_nom_linia_1"] != ''){
		$contingut_grafic_linia_nom_linia_1 = 'warning';
	}else{
		$contingut_grafic_linia_nom_linia_1 = 'default';
	}
	
	if($row["grafic_linia_nom_linia_2"] != ''){
		$contingut_grafic_linia_nom_linia_2 = 'warning';
	}else{
		$contingut_grafic_linia_nom_linia_2 = 'default';
	}
	
	if($row["grafic_linia_nom_linia_3"] != ''){
		$contingut_grafic_linia_nom_linia_3 = 'warning';
	}else{
		$contingut_grafic_linia_nom_linia_3 = 'default';
	}
	
	if($row["grafic_linia_nom_linia_4"] != ''){
		$contingut_grafic_linia_nom_linia_4 = 'warning';
	}else{
		$contingut_grafic_linia_nom_linia_4 = 'default';
	}
	
	if($row["selector_1_titol"] != ''){
		$contingut_selector_1_titol = 'warning';
	}else{
		$contingut_selector_1_titol = 'default';
	}
	
	if($row["selector_2_titol"] != ''){
		$contingut_selector_2_titol = 'warning';
	}else{
		$contingut_selector_2_titol = 'default';
	}
	
	if($row["selector_3_titol"] != ''){
		$contingut_selector_3_titol = 'warning';
	}else{
		$contingut_selector_3_titol = 'default';
	}
	
	if($row["grafic_linia_2_nom_linia_1"] != ''){
		$contingut_grafic_linia_2_nom_linia_1 = 'warning';
	}else{
		$contingut_grafic_linia_2_nom_linia_1 = 'default';
	}
	
	if($row["grafic_linia_2_nom_linia_2"] != ''){
		$contingut_grafic_linia_2_nom_linia_2 = 'warning';
	}else{
		$contingut_grafic_linia_2_nom_linia_2 = 'default';
	}
	
	if($row["grafic_linia_2_selector_1_titol"] != ''){
		$contingut_grafic_linia_2_selector_1_titol = 'warning';
	}else{
		$contingut_grafic_linia_2_selector_1_titol = 'default';
	}
	
	if($row["grafic_linia_2_selector_2_titol"] != ''){
		$contingut_grafic_linia_2_selector_2_titol = 'warning';
	}else{
		$contingut_grafic_linia_2_selector_2_titol = 'default';
	}
	
	if($row["grafic_linia_2_selector_3_titol"] != ''){
		$contingut_grafic_linia_2_selector_3_titol = 'warning';
	}else{
		$contingut_grafic_linia_2_selector_3_titol = 'default';
	}
	
	if($row["mapa_files"] != ''){
		$contingut_mapa = 'warning';
	}else{
		$contingut_mapa = 'default';
	}
	
	if($row["grafic_formatge_files"] != ''){
		$contingut_formatge = 'warning';
	}else{
		$contingut_formatge = 'default';
	}
	
	if($row["grafic_formatge_2_files"] != ''){
		$contingut_formatge_2 = 'warning';
	}else{
		$contingut_formatge_2 = 'default';
	}
	
	if($row["grafic_apilat_files"] != ''){
		$contingut_apilat = 'warning';
	}else{
		$contingut_apilat = 'default';
	}
	
	if($row["grafic_donut_files"] != ''){
		$contingut_donut = 'warning';
	}else{
		$contingut_donut = 'default';
	}
	
	if($row["grafic_combinat_files"] != ''){
		$contingut_combinat = 'warning';
	}else{
		$contingut_combinat = 'default';
	}
	if($row["grafic_combinat_serie_1"] != '' || $row["grafic_combinat_serie_1_trimestres"] != '' || $row["grafic_combinat_serie_1_anys"] != ''){
		$contingut_grafic_combinat_serie_1 = 'warning';
	}else{
		$contingut_grafic_combinat_serie_1 = 'default';
	}
	
	if($row["grafic_combinat_serie_2"] != '' || $row["grafic_combinat_serie_2_trimestres"] != '' || $row["grafic_combinat_serie_2_anys"] != ''){
		$contingut_grafic_combinat_serie_2 = 'warning';
	}else{
		$contingut_grafic_combinat_serie_2 = 'default';
	}
	
	if($row["grafic_combinat_serie_3"] != '' || $row["grafic_combinat_serie_3_trimestres"] != '' || $row["grafic_combinat_serie_3_anys"] != ''){
		$contingut_grafic_combinat_serie_3 = 'warning';
	}else{
		$contingut_grafic_combinat_serie_3 = 'default';
	}
	
	if($row["grafic_combinat_serie_4"] != '' || $row["grafic_combinat_serie_4_trimestres"] != '' || $row["grafic_combinat_serie_4_anys"] != ''){
		$contingut_grafic_combinat_serie_4 = 'warning';
	}else{
		$contingut_grafic_combinat_serie_4 = 'default';
	}
	
	if($row["grafic_combinat_serie_5"] != '' || $row["grafic_combinat_serie_5_trimestres"] != '' || $row["grafic_combinat_serie_5_anys"] != ''){
		$contingut_grafic_combinat_serie_5 = 'warning';
	}else{
		$contingut_grafic_combinat_serie_5 = 'default';
	}
	
	if($row["grafic_combinat_selector_1_titol"] != ''){
		$contingut_combinat_selector_1 = 'warning';
	}else{
		$contingut_combinat_selector_1 = 'default';
	}
	
	if($row["grafic_combinat_selector_2_titol"] != ''){
		$contingut_combinat_selector_2 = 'warning';
	}else{
		$contingut_combinat_selector_2 = 'default';
	}
	
	if($row["grafic_combinat_selector_3_titol"] != ''){
		$contingut_combinat_selector_3 = 'warning';
	}else{
		$contingut_combinat_selector_3 = 'default';
	}
	
	if($row["grafic_combinat_2_files"] != ''){
		$contingut_combinat_2 = 'warning';
	}else{
		$contingut_combinat_2 = 'default';
	}
	
	if($row["grafic_combinat_3_files"] != ''){
		$contingut_combinat_3 = 'warning';
	}else{
		$contingut_combinat_3 = 'default';
	}
	
	if($row["grafic_combinat_2_serie_1"] != '' || $row["grafic_combinat_2_serie_1_trimestres"] != '' || $row["grafic_combinat_2_serie_1_anys"] != ''){
		$contingut_grafic_combinat_2_serie_1 = 'warning';
	}else{
		$contingut_grafic_combinat_2_serie_1 = 'default';
	}
	
	if($row["grafic_combinat_2_serie_2"] != '' || $row["grafic_combinat_2_serie_2_trimestres"] != '' || $row["grafic_combinat_2_serie_2_anys"] != ''){
		$contingut_grafic_combinat_2_serie_2 = 'warning';
	}else{
		$contingut_grafic_combinat_2_serie_2 = 'default';
	}
	
	if($row["grafic_combinat_2_serie_3"] != '' || $row["grafic_combinat_2_serie_3_trimestres"] != '' || $row["grafic_combinat_2_serie_3_anys"] != ''){
		$contingut_grafic_combinat_2_serie_3 = 'warning';
	}else{
		$contingut_grafic_combinat_2_serie_3 = 'default';
	}
	
	if($row["grafic_combinat_2_serie_4"] != '' || $row["grafic_combinat_2_serie_4_trimestres"] != '' || $row["grafic_combinat_2_serie_4_anys"] != ''){
		$contingut_grafic_combinat_2_serie_4 = 'warning';
	}else{
		$contingut_grafic_combinat_2_serie_4 = 'default';
	}
	
	if($row["grafic_combinat_2_serie_5"] != '' || $row["grafic_combinat_2_serie_5_trimestres"] != '' || $row["grafic_combinat_2_serie_5_anys"] != ''){
		$contingut_grafic_combinat_2_serie_5 = 'warning';
	}else{
		$contingut_grafic_combinat_2_serie_5 = 'default';
	}
	
	if($row["grafic_combinat_2_selector_1_titol"] != ''){
		$contingut_combinat_2_selector_1 = 'warning';
	}else{
		$contingut_combinat_2_selector_1 = 'default';
	}
	
	if($row["grafic_combinat_2_selector_2_titol"] != ''){
		$contingut_combinat_2_selector_2 = 'warning';
	}else{
		$contingut_combinat_2_selector_2 = 'default';
	}
	
	if($row["grafic_combinat_2_selector_3_titol"] != ''){
		$contingut_combinat_2_selector_3 = 'warning';
	}else{
		$contingut_combinat_2_selector_3 = 'default';
	}
	
	
	if($row["grafic_combinat_3_serie_1"] != '' || $row["grafic_combinat_3_serie_1_trimestres"] != '' || $row["grafic_combinat_3_serie_1_anys"] != ''){
		$contingut_grafic_combinat_3_serie_1 = 'warning';
	}else{
		$contingut_grafic_combinat_3_serie_1 = 'default';
	}
	
	if($row["grafic_combinat_3_serie_2"] != '' || $row["grafic_combinat_3_serie_2_trimestres"] != '' || $row["grafic_combinat_3_serie_2_anys"] != ''){
		$contingut_grafic_combinat_3_serie_2 = 'warning';
	}else{
		$contingut_grafic_combinat_3_serie_2 = 'default';
	}
	
	if($row["grafic_combinat_3_serie_3"] != '' || $row["grafic_combinat_3_serie_3_trimestres"] != '' || $row["grafic_combinat_3_serie_3_anys"] != ''){
		$contingut_grafic_combinat_3_serie_3 = 'warning';
	}else{
		$contingut_grafic_combinat_3_serie_3 = 'default';
	}
	
	if($row["grafic_combinat_3_serie_4"] != '' || $row["grafic_combinat_3_serie_4_trimestres"] != '' || $row["grafic_combinat_3_serie_4_anys"] != ''){
		$contingut_grafic_combinat_3_serie_4 = 'warning';
	}else{
		$contingut_grafic_combinat_3_serie_4 = 'default';
	}
	
	if($row["grafic_combinat_3_serie_5"] != '' || $row["grafic_combinat_3_serie_5_trimestres"] != '' || $row["grafic_combinat_3_serie_5_anys"] != ''){
		$contingut_grafic_combinat_3_serie_5 = 'warning';
	}else{
		$contingut_grafic_combinat_3_serie_5 = 'default';
	}
	
	if($row["grafic_combinat_3_selector_1_titol"] != ''){
		$contingut_combinat_3_selector_1 = 'warning';
	}else{
		$contingut_combinat_3_selector_1 = 'default';
	}
	
	if($row["grafic_combinat_3_selector_2_titol"] != ''){
		$contingut_combinat_3_selector_2 = 'warning';
	}else{
		$contingut_combinat_3_selector_2 = 'default';
	}
	
	if($row["grafic_combinat_3_selector_3_titol"] != ''){
		$contingut_combinat_3_selector_3 = 'warning';
	}else{
		$contingut_combinat_3_selector_3 = 'default';
	}
	
	if($row["grafic_candeles_files"] != ''){
		$contingut_candeles = 'warning';
	}else{
		$contingut_candeles = 'default';
	}
	
	if($row["grafic_rosa_files"] != ''){
		$contingut_rosa = 'warning';
	}else{
		$contingut_rosa = 'default';
	}
	
	if($row["grafic_dispersio_files"] != ''){
		$contingut_dispersio = 'warning';
	}else{
		$contingut_dispersio = 'default';
	}
	
	if($row["grafic_collocacio_files"] != ''){
		$contingut_collocacio = 'warning';
	}else{
		$contingut_collocacio = 'default';
	}
	
	if($row["mapa_selector_1_titol"] != ''){
		$contingut_mapa_selector_1_titol = 'warning';
	}else{
		$contingut_mapa_selector_1_titol = 'default';
	}
	
	if($row["mapa_selector_2_titol"] != ''){
		$contingut_mapa_selector_2_titol = 'warning';
	}else{
		$contingut_mapa_selector_2_titol = 'default';
	}
	
	if($row["mapa_selector_3_titol"] != ''){
		$contingut_mapa_selector_3_titol = 'warning';
	}else{
		$contingut_mapa_selector_3_titol = 'default';
	}
	if($row["grafic_formatge_nom_valors"] != ''){
		$contingut_grafic_formatge_sectors = 'warning';
	}else{
		$contingut_grafic_formatge_sectors = 'default';
	}
	if($row["grafic_formatge_nom_subvalors"] != ''){
		$contingut_grafic_formatge_subsectors = 'warning';
	}else{
		$contingut_grafic_formatge_subsectors = 'default';
	}
	
	if($row["grafic_formatge_2_nom_valors"] != ''){
		$contingut_grafic_formatge_2_sectors = 'warning';
	}else{
		$contingut_grafic_formatge_2_sectors = 'default';
	}
	if($row["grafic_formatge_2_nom_subvalors"] != ''){
		$contingut_grafic_formatge_2_subsectors = 'warning';
	}else{
		$contingut_grafic_formatge_2_subsectors = 'default';
	}
	
	if($row["grafic_donut_selector_1_titol"] != ''){
		$contingut_donut_selector_1 = 'warning';
	}else{
		$contingut_donut_selector_1 = 'default';
	}
	
	if($row["grafic_donut_selector_2_titol"] != ''){
		$contingut_donut_selector_2 = 'warning';
	}else{
		$contingut_donut_selector_2 = 'default';
	}

?>
<?php
session_start();

if(!$_SESSION['email'])
{
	
    header("Location: ../login/login.php");//redirect to login page to secure the welcome page without login access.
}


if($_SESSION['email']=='carlescanals@impulsabalears.org'){
		$usuari='carlescanals';
	}else if($_SESSION['email']=='ainaripoll@impulsabalears.org'){
		$usuari='ainaripoll';
	}else if($_SESSION['email']=='alejandrocampos@impulsabalears.org'){
		$usuari='alejandrocampos';
	}else if($_SESSION['email']=='cosmegarcias@impulsabalears.org'){
		$usuari='cosmegarcias';
	}else if($_SESSION['email']=='rebeccaalemany@impulsabalears.org'){
		$usuari='rebeccaalemany';
	}else if($_SESSION['email']=='antoniriera@impulsabalears.org'){
		$usuari='antoniriera';
	}else if($_SESSION['email']=='estherdols@impulsabalears.org'){
		$usuari='estherdols';
	}else if ($_SESSION['email']=='aubamorey@impulsabalears.org'){
		$usuari='aubamorey';
	}else if ($_SESSION['email']=='lenacanellas@impulsabalears.org'){
		$usuari='lenacañellas';
	}else if ($_SESSION['email']=='carlosgallego@impulsabalears.org'){
		$usuari='carlosgallego';
	}

?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>i|monitor - Fundaci&oacute; IMPULSA BALEARS</title>
<link href="source/media/bootstrap/css/bootstrap.css" rel="stylesheet">
<link href="source/media/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

<link href="source/media/datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
<link href="source/media/css/style.css" rel="stylesheet">

<link href="source/media/tagmanager/bootstrap-tagmanager.css" rel="stylesheet">
<link href="source/media/select2/select2.css" rel="stylesheet">

<script src="source/media/js/jquery-1.8.2.min.js"></script>
<script src="source/media/bootstrap/js/bootstrap.js"></script>
<script src="source/media/ckeditor/ckeditor.js"></script>

<script
	src="source/media/datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
<script src="source/media/tagmanager/bootstrap-tagmanager.js"></script>
<script src="source/media/select2/select2.js"></script>

<script type="text/javascript" src="source/media/fancybox/jquery.mousewheel-3.0.4.pack.js"></script>
<script type="text/javascript" src="source/media/fancybox/jquery.fancybox-1.3.4.pack.js"></script>
<link rel="stylesheet" type="text/css" href="source/media/fancybox/jquery.fancybox-1.3.4.css" media="screen" />

<style>
body {
	padding-top: 60px;
	padding-bottom: 60px;
	font-family: "Raleway","Helvetica Neue", Helvetica, Arial, sans-serif;
}

.imatge_plantilla {
position: fixed;
top: 0;
right: 0;
z-index: 9500;
cursor: pointer;
width: 300px;
margin-top:60px;
margin-right:10px;
border-radius:5px;
border:1px solid #444;
}
button:focus {outline:0;}
.btn-default{
opacity: 0.2;
filter: alpha(opacity=20); /* For IE8 and earlier */
}
.btn-info {
background-color: #ffa101;
background-image: -webkit-linear-gradient(top,#ffa101,#ffa101);
}
.btn-info:hover {
background-color: #444;
background-image: -webkit-linear-gradient(top,#444,#444);
}
table{
border:0px;
}

.table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>th {
border-bottom:1px solid #efefef;
border-left:0px;
border-right:0px;
border-top:0px;
}

.table-striped tbody>tr>td{
vertical-align:middle;
}

.btn{
border:0px;
}
hr{
display:none;
}

#camps_cercle_valor, #camps_cercle_valor_1, #camps_cercle_valor_2, #camps_text_hor, #camps_taula_1, #camps_taula_2, #camps_accelerador_1, #camps_accelerador_2, #camps_accelerador_3, #camps_grafic_linia, #camps_grafic_linia_2, #camps_formatge, #camps_combinat, #camps_combinat_2_2_pare, #camps_combinat_3_2_pare, #camps_candeles, #camps_rosa, #camps_dispersio, #camps_collocacio, #camps_mapa, #camps_donut {
    background: #f5f5f5;
	padding-left:10px;
	padding-right:10px;
    border-radius: 5px;
}

img{
border-radius:5px;
border: 1px solid #444;
}

button{
margin-top:10px;
font-family: "Raleway","Helvetica Neue", Helvetica, Arial, sans-serif;
}

.modal-body {
max-height: 880px;
}
.modal.fade.in {
top: 3px;
left: 283px;

}
select,input,p {
font-family: "Raleway","Helvetica Neue", Helvetica, Arial, sans-serif;
	
}
</style>

<script type="text/javascript"> 
function popupCenter(url, title, w, h) {
var left = (screen.width/2)-(w/2);
var top = (screen.height/2)-(h/2);
return window.open(url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width='+(w+20)+', height='+h+', top='+top+', left='+left);
} 
			
			
</script> 
<link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Raleway" />
</head>
<body>

<div class="modal fade" id="modal_dash" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="width:1140px; height:0px; display:none">
  <div class="modal-dialog" style="width:1132px; height:900px; background:#fff;">
    <div class="modal-content" style="background:#fff;">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="margin-right: 4px;margin-top: 0px;">&times;</button>
      <div class="modal-body" style="height:900px; background:#fff; overflow:hidden">
          <iframe id="contingut_dash" name="contingut_dash" src="" width="1098" height="880" frameborder="0" allowtransparency="true" style="background:#fff" scrolling="no" style="overflow-x:hidden;  overflow-Y:hidden;" seamless="seamless"></iframe>  
      </div>
    </div>
  </div>
</div>

<?php if($tipus=='form' && $row["plantilla"]!=''){
echo '<div class="imatge_plantilla"><center>Plantilla número '.$row["nom_plantilla"].'</center>
<a id="fancybox-a9d24446cc1e471bf68005f34aa199e18f46287fArticlesPlantilla" href="?action=image&amp;key%5Barticles.id%5D='.$id_element.'&amp;thumbnail=0&amp;name=a9d24446cc1e471bf68005f34aa199e18f46287f.articles.plantilla&amp;value=MTQ2MTg3NDUwNS1wbGFudGlsbGFfMS5wbmc%3D&amp;file.jpg"><img src="//www.impulsabalears.org/imonitor/example/source/media/images/'.$row["plantilla"].'"></a>
</div>';
}
?>
<div class="navbar navbar-inverse navbar-fixed-top">
	<div class="navbar-inner">
		<div class="container">
			<button type="button" class="btn btn-navbar" data-toggle="collapse"
				data-target=".nav-collapse">
				<span class="icon-bar"></span> <span class="icon-bar"></span> <span
					class="icon-bar"></span>			</button>
			
			<div class="nav-collapse collapse">
				<ul class="nav">
					<li><a href="example_01.php">Canals</a></li>
					<li class="active"><a href="example_02_change_theme.php">Factors cr&iacute;tics</a></li>
					<li><a href="update_fc.php">Importació csv</a></li>
                    <li><a href="../login/logout.php">Sortir de l'aplicaci&oacute;</a> </li>
				</ul>
			</div>
			<!--/.nav-collapse -->
		</div>
        
  </div>
    <div style="float:right; margin-right:20px; margin-top:-30px; color:#ffa101"><?php if($_SESSION['email']=='carlescanals@impulsabalears.org'){
		echo 'Carles Canals';
	}else if($_SESSION['email']=='ainaripoll@impulsabalears.org'){
		echo 'Aina Ripoll';
	}else if($_SESSION['email']=='alejandrocampos@impulsabalears.org'){
		echo 'Alejandro Campos';
	}else if($_SESSION['email']=='cosmegarcias@impulsabalears.org'){
		echo 'Cosme Garcias';
	}else if($_SESSION['email']=='rebeccaalemany@impulsabalears.org'){
		echo 'Rebecca Alemany';
	}else if($_SESSION['email']=='antoniriera@impulsabalears.org'){
		echo 'Antoni Riera';
	}else if($_SESSION['email']=='estherdols@impulsabalears.org') {
		echo 'Esther Dols';
	}else if($_SESSION['email']=='aubamorey@impulsabalears.org') {
		echo 'Auba Morey';
	}else if($_SESSION['email']=='lenacanellas@impulsabalears.org') {
		echo 'Lena Cañellas';
	}else if($_SESSION['email']=='carlosgallego@impulsabalears.org') {
		echo 'Carlos Gallego';
	}
		?></div>
</div>
	<?php 
	$array_text_antic = array('<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesOrdre_element','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCercle_valor">Valor</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTecla_titol"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTecla_1_titol"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTecla_2_titol"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCercle_valor_1">Valor</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCercle_valor_2">Valor</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesText_horitzontal">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTaula_1">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTaula_2">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_titol_2">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_titol_3">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_nom_linia_1">Sèrie 0 - Nom</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_nom_linia_2">Sèrie 2 - Nom</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_nom_linia_1">Sèrie 0 - Nom</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_nom_linia_2">Sèrie 2 - Nom</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_nom_linia_3">Sèrie 3 - Nom</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_nom_linia_4">Sèrie 4 - Nom</label>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_files">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_files">','">X</a>','<a class="btn btn-mini" href="?action=view&amp;key[articles.id]=','<div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'confirm\');','">View</a>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesSelector_1_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesSelector_2_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_selector_1_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_selector_2_titol">','<td style="">Cat','<td style="">Cast','<a class="btn btn-info" href="?action=form">','No data to display.','Copy</a>','Edit</a>','Delete</a>','placeholder="Modificat per"','Accelerador_files"','Accelerador_columnes"','Accelerador_files_2"','Accelerador_columnes_2"','Accelerador_files_3"','Accelerador_columnes_3"','Cercle_files"','Cercle_columnes"','Cercle_files_1"','Cercle_columnes_1"','Cercle_files_2"','Cercle_columnes_2"','Tecla_files"','Tecla_columnes"','Tecla_1_files"','Tecla_1_columnes"','Tecla_2_files"','Tecla_2_columnes"','Accelerador_files"','Accelerador_columnes"','Accelerador_files_2"','Accelerador_columnes_2"','Accelerador_files_3"','Accelerador_columnes_3"','style="background:#f9f9f9;"','<h2>Factors crítics</h2>','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_files">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_2_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_apilat_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_candeles_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_rosa_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_dispersio_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_collocacio_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesSelector_3_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_selector_3_titol">','href="?page=1&amp;action=view&amp;key[articles.id]=','href="?page=2&amp;action=view&amp;key[articles.id]=','href="?page=3&amp;action=view&amp;key[articles.id]=','href="?page=4&amp;action=view&amp;key[articles.id]=','href="?page=5&amp;action=view&amp;key[articles.id]=','href="?action=view&amp;order%5Bf%5D=articles.modificat_per&amp;order%5Bt%5D=asc&amp;key[articles.id]=','href="?action=view&amp;order%5Bf%5D=articles.idioma&amp;order%5Bt%5D=asc&amp;key[articles.id]=','href="?action=view&amp;order%5Bf%5D=articles.activat&amp;order%5Bt%5D=asc&amp;key[articles.id]=','href="?action=view&amp;order%5Bf%5D=articles.article_date&amp;order%5Bt%5D=asc&amp;key[articles.id]=','href="?action=view&amp;order%5Bf%5D=articles.category_id&amp;order%5Bt%5D=asc&amp;key[articles.id]=','href="?action=view&amp;order%5Bf%5D=articles.grup&amp;order%5Bt%5D=asc&amp;key[articles.id]=','href="?action=view&amp;order%5Bf%5D=articles.article_title&amp;order%5Bt%5D=asc&amp;key[articles.id]=','placeholder="Modificat"','id="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesArticle_date"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesModificat_per"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesArticle_date"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_visualitzacio_mesos','class="btn btn-default','class="btn btn-warning','<br><button','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_selector_1_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_selector_2_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_selector_1_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_selector_1_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_selector_1_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_selector_2_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_selector_2_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_selector_2_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_selector_3_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_selector_3_titol">','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_selector_3_titol">','<div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success"','</div><br><div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'save\');','<button type="button" style="display:none" class="btn btn-default btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector','style="display:none" class="btn btn-default btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_1','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_1"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_1"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_1"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_2"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_3"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_4"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_5"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_2"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_2"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_3"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_3"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_4"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_4"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_5"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_5"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_ajuda','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_ajuda','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_ajuda','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_ajuda','<div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'save\');','<div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'confirm\');','<button type="button" style="display:none" class="btn btn-default btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_visualitzacio_mesos','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_visualitzacio_mesos','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_files','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_files','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_files','"#camps_linia_2"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_selector_1_titol','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_selector_2_titol','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_selector_3_titol','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_files','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_nom_valors','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_nom_subvalors','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_ajuda','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_2_nom_valors','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_2_nom_subvalors','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_2_ajuda','class="btn btn-mini" onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=',
'<label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_selector_titol">',
'<label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_selector_titol_2">',
'<label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_selector_titol_3">',
'Accelerador_selector_titol"','Accelerador_selector_titol_2"','Accelerador_selector_titol_3"',
'Accelerador_selector_noms"','Accelerador_selector_noms_2"','Accelerador_selector_noms_3"',
'Accelerador_selector_valors"','Accelerador_selector_valors_2"','Accelerador_selector_valors_3"','>Cancel&middot;lar</a>');

	
	$array_text_nou = array('<br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesOrdre_element','<button type="button" class="btn btn-'.$contingut_cercle.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_cercle_valor">CERCLE VALOR</button>
  <div id="camps_cercle_valor" class="collapse">    <br><h2>Cercle valor</h2><img src="img/cercle_valors_mostra.png" style="position:relative; float:right; width:150px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCercle_valor">Valor</label>','</div><br><button type="button" class="btn btn-'.$contingut_tecla.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_tecla_valor">TECLA COMPONENT-VALOR</button>
  <div id="camps_tecla_valor" class="collapse">    <br><h2>Tecla component-valor</h2><img src="img/tecla_valor_mostra.png" style="position:relative; float:right; width:150px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTecla_titol"','</div><br><button type="button" class="btn btn-'.$contingut_tecla_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_tecla_1_valor">TECLA COMPONENT-VALOR 2</button>
  <div id="camps_tecla_1_valor" class="collapse">    <br><h2>Tecla component-valor 2</h2><img src="img/tecla_valor_mostra.png" style="position:relative; float:right; width:150px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTecla_1_titol"','</div><br><button type="button" class="btn btn-'.$contingut_tecla_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_tecla_2_valor">TECLA COMPONENT-VALOR 3</button>
  <div id="camps_tecla_2_valor" class="collapse">    <br><h2>Tecla component-valor 3</h2><img src="img/tecla_valor_mostra.png" style="position:relative; float:right; width:150px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTecla_2_titol"','</div><br><button type="button" class="btn btn-'.$contingut_cercle_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_cercle_valor_1">CERCLE VALOR 1</button>
  <div id="camps_cercle_valor_1" class="collapse">    <br><h2>Cercle valor 1</h2><img src="img/cercle_valors_mostra.png" style="position:relative; float:right; width:150px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCercle_valor_1">Valor</label>','</div><br><button type="button" class="btn btn-'.$contingut_cercle_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_cercle_valor_2">CERCLE VALOR 2</button>
  <div id="camps_cercle_valor_2" class="collapse">    <br><h2>Cercle valor 2</h2><img src="img/cercle_valors_mostra.png" style="position:relative; float:right; width:150px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCercle_valor_2">Valor</label>','</div><br><button type="button" class="btn btn-'.$contingut_text_horitzontal.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_text_hor">TEXT/TAULA 0</button>
  <div id="camps_text_hor" class="collapse">    <br><h2>TEXT/TAULA 0</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesText_horitzontal">','</div><br><button type="button" class="btn btn-'.$contingut_taula_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_taula_1">TEXT/TAULA 1</button>
  <div id="camps_taula_1" class="collapse"> <br><h2>TEXT/TAULA 1</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTaula_1">','</div><br><button type="button" class="btn btn-'.$contingut_taula_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_taula_2">TEXT/TAULA 2</button>
  <div id="camps_taula_2" class="collapse"> <br><h2>TEXT/TAULA 2</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesTaula_2">','</div><br><button type="button" class="btn btn-'.$contingut_accelerador.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_accelerador_1">ACCELERADOR 1</button>
  <div id="camps_accelerador_1" class="collapse"> <br><h2>Gràfic accelerador 1</h2><img src="img/accelerador_mostra.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_titol">','</div></div><br><button type="button" class="btn btn-'.$contingut_accelerador_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_accelerador_2">ACCELERADOR 2</button>
  <div id="camps_accelerador_2" class="collapse"> <br><h2>Gràfic accelerador 2</h2><img src="img/accelerador_mostra.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_titol_2">','</div></div><br><button type="button" class="btn btn-'.$contingut_accelerador_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_accelerador_3">ACCELERADOR 3</button>
  <div id="camps_accelerador_3" class="collapse"> <br><h2>Gràfic accelerador 3</h2><img src="img/accelerador_mostra.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_titol_3">','</div></div><br><button type="button" class="btn btn-'.$contingut_grafic_linia.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_grafic_linia">GR&Agrave;FIC COMPARADOR</button>
  <div id="camps_grafic_linia" class="collapse"><br><h2>Gràfic comparador</h2><img src="img/grafic_linia_mostra.png" style="position:relative; float:right; width:400px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_titol">','</div><br><button type="button" class="btn btn-'.$contingut_grafic_linia_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_grafic_linia_2">GR&Agrave;FIC COMPARADOR 2</button>
  <div id="camps_grafic_linia_2" class="collapse"><br><h2>Gràfic comparador 2</h2><img src="img/grafic_linia_mostra.png" style="position:relative; float:right; width:400px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_titol">','<br><button type="button" class="btn btn-'.$contingut_grafic_linia_nom_linia_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_1">Sèrie principal</button>
  <div id="camps_linia_1" class="collapse"> <br><h3><span style="color:#999">Sèrie principal</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_nom_linia_1"><b>Nom</b></label>','</div><button type="button" class="btn btn-'.$contingut_grafic_linia_nom_linia_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_2">Sèrie 2</button>
  <div id="camps_linia_2" class="collapse"> <br><h3><span style="color:#999">Sèrie 2</span></h3><hr><div class="control-group "><label style="" class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_nom_linia_2"><b>Sèrie 2 - Nom</b></label>','<br><button type="button" class="btn btn-'.$contingut_grafic_linia_2_nom_linia_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_1_2">Sèrie principal</button>
  <div id="camps_linia_1_2" class="collapse"> <br><h3><span style="color:#999">Sèrie principal</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_nom_linia_1"><b>Nom</b></label>','</div><button type="button" class="btn btn-'.$contingut_grafic_linia_2_nom_linia_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_2_2">Sèrie 2</button>
  <div id="camps_linia_2_2" class="collapse"> <br><h3><span style="color:#999">Sèrie 2</span></h3><hr><div class="control-group "><label style="" class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_nom_linia_2"><b>Sèrie 2 - Nom</b></label>','</div><button type="button" class="btn btn-'.$contingut_grafic_linia_nom_linia_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_3">Sèrie 3</button>
  <div id="camps_linia_3" class="collapse"> <br><h3><span style="color:#999">Sèrie 3</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_nom_linia_3"><b>Sèrie 3 - Nom</b></label>','</div><button type="button" class="btn btn-'.$contingut_grafic_linia_nom_linia_4.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_4">Sèrie 4</button>
  <div id="camps_linia_4" class="collapse"> <br><h3><span style="color:#999">Sèrie 4</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_nom_linia_4"><b>Sèrie 4 - Nom</b></label>','<hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_files">','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_files">','">X</a>

<div class="modal hide fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
         <h3 id="myModalLabel">Modal header</h3>

    </div>
    <div class="modal-body"></div>
</div>','<a class="boto_dash btn btn-mini" data-toggle="modal" data-target="#modal_dash" onClick="javascript:loadIframe(\'contingut_dash\', \'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','<div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'confirm\');','\');"><i class="icon-eye-open icon-black"></i></a>','</div><br><button type="button" class="btn btn-'.$contingut_selector_1_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_1">SELECTOR 1</button>
  <div id="camps_selector_1" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesSelector_1_titol">','</div><br><button type="button" class="btn btn-'.$contingut_selector_2_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_2">SELECTOR 2</button>
  <div id="camps_selector_2" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesSelector_2_titol">','</div><br><button type="button" class="btn btn-'.$contingut_grafic_linia_2_selector_1_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_1_2">SELECTOR 1</button>
  <div id="camps_selector_1_2" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_selector_1_titol">','</div><br><button type="button" class="btn btn-'.$contingut_grafic_linia_2_selector_2_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_2_1">SELECTOR 2</button>
  <div id="camps_selector_2_1" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_selector_2_titol">','<td style="background:#ffa101">Cat','<td style="background:#999">Cast','<a class="btn btn-info" href="//www.impulsabalears.org/imonitor/example/graella.php">','No hi ha elements.','Duplicar</a>','<i class="icon-edit icon-white"></i></a>','<i class="icon-remove icon-white"></i></a>','placeholder="Modificat per" readonly','Accelerador_files" ','Accelerador_columnes" ','Accelerador_files_2" ','Accelerador_columnes_2" ','Accelerador_files_3" ','Accelerador_columnes_3" ','Cercle_files" readonly','Cercle_columnes" readonly','Cercle_files_1" readonly','Cercle_columnes_1" readonly','Cercle_files_2" readonly','Cercle_columnes_2" readonly','Tecla_files" readonly','Tecla_columnes" readonly','Tecla_1_files" readonly','Tecla_1_columnes" readonly','Tecla_2_files" readonly','Tecla_2_columnes" readonly','Accelerador_files" readonly','Accelerador_columnes" readonly','Accelerador_files_2" readonly','Accelerador_columnes_2" readonly','Accelerador_files_3" readonly','Accelerador_columnes_3" readonly','style="background:#f9f9f9; border:0px"','<h2>'.utf8_encode($row["article_title"]).'</h2>','</div><br><button type="button" class="btn btn-'.$contingut_mapa.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_mapa">MAPA</button>
  <div id="camps_mapa" class="collapse"><br><h2>Mapa</h2><img src="img/mapa_mostra_1.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_titol">','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_files">','</div><br><button type="button" class="btn btn-'.$contingut_formatge.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_formatge">GRÀFICS DISTRIBUCIÓ COMBINATS</button>
  <div id="camps_formatge" class="collapse"><br><h2>Gràfic distribució combinats</h2><img src="img/formatge_mostra.png" style="position:relative; float:right; width:200px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_titol">','</div><br><button type="button" class="btn btn-'.$contingut_formatge_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_formatge_2">GRÀFICS DISTRIBUCIÓ COMBINATS 2</button>
  <div id="camps_formatge_2" class="collapse"><br><h2>Gràfic distribució combinats 2</h2><img src="img/formatge_mostra.png" style="position:relative; float:right; width:200px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_2_titol">','</div><br><button type="button" class="btn btn-'.$contingut_apilat.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_apilat">GRÀFIC APILAT/L&Iacute;NIES</button>
  <div id="camps_apilat" class="collapse"><br><h2>Gràfic apilat</h2><img src="img/mostra_apilat.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesApilat_titol">','</div><br><button type="button" class="btn btn-'.$contingut_donut.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_donut">GRÀFICS DISTRIBUCIÓ</button>
  <div id="camps_donut" class="collapse"><br><h2>Gràfics distribució</h2><img src="img/mostra_donut.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesDonut_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat">GRÀFICS BÀSICS</button>
  <div id="camps_combinat" class="collapse"><br><h2>Gràfics bàsics</h2><img src="img/mostra_combinat.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCombinat_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_2_2_pare">GRÀFICS BÀSICS 2</button>
  <div id="camps_combinat_2_2_pare" class="collapse"><br><h2>Gràfics bàsics 2</h2><img src="img/mostra_combinat.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlescombinat_2_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_3_2_pare">GRÀFICS BÀSICS 3</button>
  <div id="camps_combinat_3_2_pare" class="collapse"><br><h2>Gràfics bàsics 3</h2><img src="img/mostra_combinat.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlescombinat_3_titol">','</div><br><button type="button" class="btn btn-'.$contingut_candeles.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_candeles">GRÀFIC DE CANDELES</button>
  <div id="camps_candeles" class="collapse"><br><h2>Gràfic de candeles</h2><img src="img/mostra_candeles.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCandeles_titol">','</div><br><button type="button" class="btn btn-'.$contingut_rosa.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_rosa" id="camps_rosa">GRÀFIC DE ROSA</button>
  <div id="camps_rosa" class="collapse"><br><h2>Gràfic de rosa</h2><img src="img/mostra_rosa.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesRosa_titol">','</div><br><button type="button" class="btn btn-'.$contingut_dispersio.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_dispersio">GRÀFIC DE DISPERSI&Oacute;</button>
  <div id="camps_dispersio" class="collapse"><br><h2>Gràfic de dispersio</h2><img src="img/mostra_dispersio.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesDispersio_titol">','</div><br><button type="button" class="btn btn-'.$contingut_collocacio.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_collocacio">GRÀFIC DE COL&middot;LOCACI&Oacute; FIXA</button>
  <div id="camps_collocacio" class="collapse"><br><h2>Gràfic de col&middot;locaci&oacute; fixa</h2><img src="img/mostra_collocacio.png" style="position:relative; float:right; width:300px; margin-top:-65px"><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesCollocacio_titol">','</div><br><button type="button" class="btn btn-'.$contingut_selector_3_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_3">SELECTOR 3</button>
  <div id="camps_selector_3" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesSelector_3_titol">','</div><br><button type="button" class="btn btn-'.$contingut_grafic_linia_2_selector_3_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_3_2">SELECTOR 3</button>
  <div id="camps_selector_3_2" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_selector_3_titol">','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','onclick="javascript:popupCenter(\'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=','placeholder="Modificat" readonly','id="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesArticle_date" readonly','<div class="control-group " style=" display:none"><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesModificat_per"','<div class="control-group " style=" display:none"><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesArticle_date"','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_visualitzacio_mesos','style="display:" class="btn btn-default','style="margin-bottom:0px" class="btn btn-warning','<button','<button type="button" class="btn btn-'.$contingut_donut_selector_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_donut">SELECTOR 1</button>
  <div id="camps_selector_donut" class="collapse"> <br><h2>Selector 1</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_selector_1_titol">','</div><button type="button" class="btn btn-'.$contingut_donut_selector_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_2_donut">SELECTOR 2</button>
  <div id="camps_selector_2_donut" class="collapse"> <br><h2>Selector 2</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_selector_2_titol">','<br><button type="button" class="btn btn-'.$contingut_combinat_selector_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_1">SELECTOR 1</button>
  <div id="camps_selector_combinat_1" class="collapse"> <br><h2>Selector 1</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_selector_1_titol">','<br><button type="button" class="btn btn-'.$contingut_combinat_2_selector_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_2_1">SELECTOR 1</button>
  <div id="camps_selector_combinat_2_1" class="collapse"> <br><h2>Selector 1</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_selector_1_titol">','<br><button type="button" class="btn btn-'.$contingut_combinat_3_selector_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_3_1">SELECTOR 1</button>
  <div id="camps_selector_combinat_3_1" class="collapse"> <br><h2>Selector 1</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_selector_1_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat_selector_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_2">SELECTOR 2</button>
  <div id="camps_selector_combinat_2" class="collapse"> <br><h2>Selector 2</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_selector_2_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat_2_selector_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_2_2">SELECTOR 2</button>
  <div id="camps_selector_combinat_2_2" class="collapse"> <br><h2>Selector 2</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_selector_2_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat_3_selector_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_3_2">SELECTOR 2</button>
  <div id="camps_selector_combinat_3_2" class="collapse"> <br><h2>Selector 2</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_selector_2_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat_selector_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_3">SELECTOR 3</button>
  <div id="camps_selector_combinat_3" class="collapse"> <br><h2>Selector 3</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_selector_3_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat_2_selector_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_2_3">SELECTOR 3</button>
  <div id="camps_selector_combinat_2_3" class="collapse"> <br><h2>Selector 3</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_selector_3_titol">','</div><br><button type="button" class="btn btn-'.$contingut_combinat_3_selector_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector_combinat_3_3">SELECTOR 3</button>
  <div id="camps_selector_combinat_3_3" class="collapse"> <br><h2>Selector 3</h2><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_selector_3_titol">','<br><div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success"','<br><div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'save\');','<button type="button" style="display:block" class="btn btn-default btn-block btn-lg" data-toggle="collapse" data-target="#camps_selector','style="display:block" class="btn btn-default btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_1','<br><button type="button" class="btn btn-'.$contingut_grafic_combinat_serie_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_1">Sèrie 1</button>
  <div id="camps_combinat_1" class="collapse"> <br><h3><span style="color:#999">Sèrie 1</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_1"','<br><button type="button" class="btn btn-'.$contingut_grafic_combinat_2_serie_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_2_1">Sèrie 1</button>
  <div id="camps_combinat_2_1" class="collapse"> <br><h3><span style="color:#999">Sèrie 1</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_1"','<br><button type="button" class="btn btn-'.$contingut_grafic_combinat_3_serie_1.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_3_1">Sèrie 1</button>
  <div id="camps_combinat_3_1" class="collapse"> <br><h3><span style="color:#999">Sèrie 1</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_1"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_3_serie_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_3_2">Sèrie 2</button>
  <div id="camps_combinat_3_2" class="collapse"> <br><h3><span style="color:#999">Sèrie 2</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_2"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_3_serie_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_3_3">Sèrie 3</button>
  <div id="camps_combinat_3_3" class="collapse"> <br><h3><span style="color:#999">Sèrie 3</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_3"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_3_serie_4.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_3_4">Sèrie 4</button>
  <div id="camps_combinat_3_4" class="collapse"> <br><h3><span style="color:#999">Sèrie 4</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_4"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_3_serie_5.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_3_5">Sèrie 5</button>
  <div id="camps_combinat_3_5" class="collapse"> <br><h3><span style="color:#999">Sèrie 5</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_serie_5"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_serie_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_2">Sèrie 2</button>
  <div id="camps_combinat_2" class="collapse"> <br><h3><span style="color:#999">Sèrie 2</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_2"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_2_serie_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_2_2">Sèrie 2</button>
  <div id="camps_combinat_2_2" class="collapse"> <br><h3><span style="color:#999">Sèrie 2</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_2"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_serie_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_3">Sèrie 3</button>
  <div id="camps_combinat_3" class="collapse"> <br><h3><span style="color:#999">Sèrie 3</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_3"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_2_serie_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_2_3">Sèrie 3</button>
  <div id="camps_combinat_2_3" class="collapse"> <br><h3><span style="color:#999">Sèrie 3</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_3"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_serie_4.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_4">Sèrie 4</button>
  <div id="camps_combinat_4" class="collapse"> <br><h3><span style="color:#999">Sèrie 4</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_4"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_2_serie_4.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_2_4">Sèrie 4</button>
  <div id="camps_combinat_2_4" class="collapse"> <br><h3><span style="color:#999">Sèrie 4</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_4"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_serie_5.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_5">Sèrie 5</button>
  <div id="camps_combinat_5" class="collapse"> <br><h3><span style="color:#999">Sèrie 5</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_serie_5"','</div><br><button type="button" class="btn btn-'.$contingut_grafic_combinat_2_serie_5.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_combinat_2_5">Sèrie 5</button>
  <div id="camps_combinat_2_5" class="collapse"> <br><h3><span style="color:#999">Sèrie 5</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_serie_5"','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_ajuda','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_ajuda','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_ajuda','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_ajuda','<div id="divLoading" style="margin: 0px; padding: 0px; position: fixed; right: 0px; top: 0px; width: 100%; height: 100%; background-color: rgb(102, 102, 102); z-index: 30001; opacity: 0.8;">
<p style="position: absolute; color: White; top: 40%; left: 50%; margin-left: -150px; text-align:center">
Guardant els canvis...<br><br>
<img src="//thecvsquad.com/img/progress_bar.gif" style=" border:0px; width:300px">
</p>
</div><div class="control-group"><label class="control-label"></label>
<div class="controls"><a id="guardar_canvis" class="btn btn-success" onclick="$(\'#action_type\').val(\'save\');','</div><br><br><div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'confirm\');','<button type="button" style="display:block" class="btn btn-default btn-block btn-lg" data-toggle="collapse" data-target="#camps_linia_','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_visualitzacio_mesos','<div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_visualitzacio_mesos','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_files','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_files','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_files','"#camps_linia_2" style=" display::none"','<button type="button" class="btn btn-'.$contingut_mapa_selector_1_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_mapa_selector_1">SELECTOR 1</button>
  <div id="camps_mapa_selector_1" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_selector_1_titol"','</div><button type="button" class="btn btn-'.$contingut_mapa_selector_2_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_mapa_selector_2">SELECTOR 2</button>
  <div id="camps_mapa_selector_2" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_selector_2_titol"','</div><button type="button" class="btn btn-'.$contingut_mapa_selector_3_titol.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_mapa_selector_3">SELECTOR 3</button>
  <div id="camps_mapa_selector_3" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_selector_3_titol"','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesMapa_files','<br><button type="button" class="btn btn-'.$contingut_grafic_formatge_sectors.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_formatge_sectors">Categories formatge</button>
  <div id="camps_formatge_sectors" class="collapse"> <br><h3><span style="color:#999">Categories formatge</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_nom_valors','</div><button type="button" class="btn btn-'.$contingut_grafic_formatge_subsectors.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_formatge_subsectors">Categories donut</button>
  <div id="camps_formatge_subsectors" class="collapse"> <br><h3><span style="color:#999">Categories donut</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_nom_subvalors','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_ajuda','<br><button type="button" class="btn btn-'.$contingut_grafic_formatge_2_sectors.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_formatge_2_sectors">Categories formatge</button>
  <div id="camps_formatge_2_sectors" class="collapse"> <br><h3><span style="color:#999">Categories formatge</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_2_nom_valors','</div><button type="button" class="btn btn-'.$contingut_grafic_formatge_2_subsectors.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_formatge_2_subsectors">Categories donut</button>
  <div id="camps_formatge_2_subsectors" class="collapse"> <br><h3><span style="color:#999">Categories donut</span></h3><hr><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_2_nom_subvalors','</div><br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_formatge_2_ajuda','class="boto_dash btn btn-mini" data-toggle="modal" data-target="#modal_dash" onClick="javascript:loadIframe(\'contingut_dash\', \'https://impulsabalears.org/october_apps/iglobal/dashboard.php?id=',
'</div><br><button type="button" class="btn btn-'.$accelerador_selector_noms.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_accelerador_selector">SELECTOR</button>
  <div id="camps_accelerador_selector" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_selector_titol">',
'</div><br><button type="button" class="btn btn-'.$accelerador_selector_noms_2.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_accelerador_selector_2">SELECTOR</button>
  <div id="camps_accelerador_selector_2" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_selector_titol_2">',
'</div><br><button type="button" class="btn btn-'.$accelerador_selector_noms_3.' btn-block btn-lg" data-toggle="collapse" data-target="#camps_accelerador_selector_3">SELECTOR</button>
  <div id="camps_accelerador_selector_3" class="collapse"> <br><div class="control-group "><label class="control-label" for="a9d24446cc1e471bf68005f34aa199e18f46287fArticlesAccelerador_selector_titol_3">' ,
'Accelerador_selector_titol" '.$accelerador_selector,
'Accelerador_selector_titol_2" '.$accelerador_selector_2,
'Accelerador_selector_titol_3" '.$accelerador_selector_3,
'Accelerador_selector_noms" '.$accelerador_selector,
'Accelerador_selector_noms_2" '.$accelerador_selector_2,
'Accelerador_selector_noms_3" '.$accelerador_selector_3,
'Accelerador_selector_valors" '.$accelerador_selector,
'Accelerador_selector_valors_2" '.$accelerador_selector_2,
'Accelerador_selector_valors_3" '.$accelerador_selector_3,
'>Cancel&middot;lar</a>&nbsp;&nbsp;&nbsp;&nbsp;<a class="btn btn-warning" style="float:right;" onclick="javascript:enviar_alerta(\''.$id_element.'\');">Enviar alerta</a>&nbsp;&nbsp;&nbsp;<a href="#modal_usuaris" data-toggle="modal" data-target="#modal_usuaris" style="color:#ffa101; margin-left:550px;">Usuaris</a>');
 
	
  
  if($crear_dash == 'ok'){
		$array_text_pre_variables = array ('ArticlesTecla_files"','ArticlesTecla_columnes"','ArticlesTecla_x"','ArticlesTecla_y"','ArticlesTecla_1_files"','ArticlesTecla_1_columnes"','ArticlesTecla_1_x"','ArticlesTecla_1_y"','ArticlesTecla_2_files"','ArticlesTecla_2_columnes"','ArticlesTecla_2_x"','ArticlesTecla_2_y"','ArticlesCercle_files"','ArticlesCercle_columnes"','ArticlesCercle_x"','ArticlesCercle_y"','ArticlesCercle_files_1"','ArticlesCercle_columnes_1"','ArticlesCercle_x_1"','ArticlesCercle_y_1"','ArticlesCercle_files_2"','ArticlesCercle_columnes_2"','ArticlesCercle_x_2"','ArticlesCercle_y_2"','Text_horitzontal_files"','Text_horitzontal_columnes"','Text_horitzontal_x"','Text_horitzontal_y"','ArticlesTaula_1_files"','ArticlesTaula_1_columnes"','ArticlesTaula_1_x"','ArticlesTaula_1_y"','ArticlesTaula_2_files"','ArticlesTaula_2_columnes"','ArticlesTaula_2_x"','ArticlesTaula_2_y"','ArticlesAccelerador_files"','ArticlesAccelerador_columnes"','ArticlesAccelerador_x"','ArticlesAccelerador_y"','ArticlesAccelerador_files_2"','ArticlesAccelerador_columnes_2"','ArticlesAccelerador_x_2"','ArticlesAccelerador_y_2"','ArticlesAccelerador_files_3"','ArticlesAccelerador_columnes_3"','ArticlesAccelerador_x_3"','ArticlesAccelerador_y_3"','ArticlesGrafic_linia_files"','ArticlesGrafic_linia_columnes"','ArticlesGrafic_linia_posicio_x"','ArticlesGrafic_linia_posicio_y"','ArticlesGrafic_linia_2_files"','ArticlesGrafic_linia_2_columnes"','ArticlesGrafic_linia_2_posicio_x"','ArticlesGrafic_linia_2_posicio_y"','ArticlesMapa_files"','ArticlesMapa_columnes"','ArticlesMapa_x"','ArticlesMapa_y"','ArticlesGrafic_formatge_files"','ArticlesGrafic_formatge_columnes"','ArticlesGrafic_formatge_posicio_x"','ArticlesGrafic_formatge_posicio_y"','ArticlesGrafic_formatge_2_files"','ArticlesGrafic_formatge_2_columnes"','ArticlesGrafic_formatge_2_posicio_x"','ArticlesGrafic_formatge_2_posicio_y"','ArticlesGrafic_apilat_files"','ArticlesGrafic_apilat_columnes"','ArticlesGrafic_apilat_posicio_x"','ArticlesGrafic_apilat_posicio_y"','ArticlesGrafic_donut_files"','ArticlesGrafic_donut_columnes"','ArticlesGrafic_donut_posicio_x"','ArticlesGrafic_donut_posicio_y"','ArticlesGrafic_combinat_files"','ArticlesGrafic_combinat_columnes"','ArticlesGrafic_combinat_posicio_x"','ArticlesGrafic_combinat_posicio_y"','ArticlesGrafic_combinat_2_files"','ArticlesGrafic_combinat_2_columnes"','ArticlesGrafic_combinat_2_posicio_x"','ArticlesGrafic_combinat_2_posicio_y"','ArticlesGrafic_combinat_3_files"','ArticlesGrafic_combinat_3_columnes"','ArticlesGrafic_combinat_3_posicio_x"','ArticlesGrafic_combinat_3_posicio_y"','ArticlesGrafic_candeles_files"','ArticlesGrafic_candeles_columnes"','ArticlesGrafic_candeles_posicio_x"','ArticlesGrafic_candeles_posicio_y"','ArticlesGrafic_rosa_files"','ArticlesGrafic_rosa_columnes"','ArticlesGrafic_rosa_posicio_x"','ArticlesGrafic_rosa_posicio_y"','ArticlesGrafic_dispersio_files"','ArticlesGrafic_dispersio_columnes"','ArticlesGrafic_dispersio_posicio_x"','ArticlesGrafic_dispersio_posicio_y"','ArticlesGrafic_collocacio_files"','ArticlesGrafic_collocacio_columnes"','ArticlesGrafic_collocacio_posicio_x"','ArticlesGrafic_collocacio_posicio_y"','<div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'confirm\')');

		$array_text_variables = array ('ArticlesTecla_files" value="'.$_GET['files_tecla_0'].'"','ArticlesTecla_columnes" value="'.$_GET['columnes_tecla_0'].'"','ArticlesTecla_x" value="'.$_GET['posicio_x_tecla_0'].'"','ArticlesTecla_y" value="'.$_GET['posicio_y_tecla_0'].'"','ArticlesTecla_1_files" value="'.$_GET['files_tecla_1'].'"','ArticlesTecla_1_columnes" value="'.$_GET['columnes_tecla_1'].'"','ArticlesTecla_1_x" value="'.$_GET['posicio_x_tecla_1'].'"','ArticlesTecla_1_y" value="'.$_GET['posicio_y_tecla_1'].'"','ArticlesTecla_2_files" value="'.$_GET['files_tecla_2'].'"','ArticlesTecla_2_columnes" value="'.$_GET['columnes_tecla_2'].'"','ArticlesTecla_2_x" value="'.$_GET['posicio_x_tecla_2'].'"','ArticlesTecla_2_y" value="'.$_GET['posicio_y_tecla_2'].'"','ArticlesCercle_files" value="'.$_GET['files_marcador_0'].'"','ArticlesCercle_columnes" value="'.$_GET['columnes_marcador_0'].'"','ArticlesCercle_x" value="'.$_GET['posicio_x_marcador_0'].'"','ArticlesCercle_y" value="'.$_GET['posicio_y_marcador_0'].'"','ArticlesCercle_files_1" value="'.$_GET['files_marcador_1'].'"','ArticlesCercle_columnes_1" value="'.$_GET['columnes_marcador_1'].'"','ArticlesCercle_x_1" value="'.$_GET['posicio_x_marcador_1'].'"','ArticlesCercle_y_1" value="'.$_GET['posicio_y_marcador_1'].'"','ArticlesCercle_files_2" value="'.$_GET['files_marcador_2'].'"','ArticlesCercle_columnes_2" value="'.$_GET['columnes_marcador_2'].'"','ArticlesCercle_x_2" value="'.$_GET['posicio_x_marcador_2'].'"','ArticlesCercle_y_2" value="'.$_GET['posicio_y_marcador_2'].'"','Text_horitzontal_files" value="'.$_GET['files_taula_0'].'"','Text_horitzontal_columnes" value="'.$_GET['columnes_taula_0'].'"','Text_horitzontal_x"  value="'.$_GET['posicio_x_taula_0'].'"','Text_horitzontal_y"  value="'.$_GET['posicio_y_taula_0'].'"','ArticlesTaula_1_files" value="'.$_GET['files_taula_1'].'"','ArticlesTaula_1_columnes" value="'.$_GET['columnes_taula_1'].'"','ArticlesTaula_1_x" value="'.$_GET['posicio_x_taula_1'].'"','ArticlesTaula_1_y" value="'.$_GET['posicio_y_taula_1'].'"','ArticlesTaula_2_files" value="'.$_GET['files_taula_2'].'"','ArticlesTaula_2_columnes" value="'.$_GET['columnes_taula_2'].'"','ArticlesTaula_2_x" value="'.$_GET['posicio_x_taula_2'].'"','ArticlesTaula_2_y" value="'.$_GET['posicio_y_taula_2'].'"','ArticlesAccelerador_files" value="'.$_GET['files_accelerador_0'].'"','ArticlesAccelerador_columnes" value="'.$_GET['columnes_accelerador_0'].'"','ArticlesAccelerador_x" value="'.$_GET['posicio_x_accelerador_0'].'"','ArticlesAccelerador_y"
		value="'.$_GET['posicio_y_accelerador_0'].'"','ArticlesAccelerador_files_2" value="'.$_GET['files_accelerador_1'].'"','ArticlesAccelerador_columnes_2" value="'.$_GET['columnes_accelerador_1'].'"','ArticlesAccelerador_x_2" value="'.$_GET['posicio_x_accelerador_1'].'"','ArticlesAccelerador_y_2" value="'.$_GET['posicio_y_accelerador_1'].'"','ArticlesAccelerador_files_3" value="'.$_GET['files_accelerador_2'].'"','ArticlesAccelerador_columnes_3" value="'.$_GET['columnes_accelerador_2'].'"','ArticlesAccelerador_x_3" value="'.$_GET['posicio_x_accelerador_2'].'"','ArticlesAccelerador_y_3" value="'.$_GET['posicio_y_accelerador_2'].'"','ArticlesGrafic_linia_files" value="'.$_GET['files_linies_0'].'"','ArticlesGrafic_linia_columnes" value="'.$_GET['columnes_linies_0'].'"','ArticlesGrafic_linia_posicio_x" value="'.$_GET['posicio_x_linies_0'].'"','ArticlesGrafic_linia_posicio_y" value="'.$_GET['posicio_y_linies_0'].'"','ArticlesGrafic_linia_2_files" value="'.$_GET['files_linies_1'].'"','ArticlesGrafic_linia_2_columnes" value="'.$_GET['columnes_linies_1'].'"','ArticlesGrafic_linia_2_posicio_x" value="'.$_GET['posicio_x_linies_1'].'"','ArticlesGrafic_linia_2_posicio_y" value="'.$_GET['posicio_y_linies_1'].'"','ArticlesMapa_files" value="'.$_GET['files_municipis_0'].'"','ArticlesMapa_columnes" value="'.$_GET['columnes_municipis_0'].'"','ArticlesMapa_x" value="'.$_GET['posicio_x_municipis_0'].'"','ArticlesMapa_y" value="'.$_GET['posicio_y_municipis_0'].'"','ArticlesGrafic_formatge_files" value="'.$_GET['files_formatge_0'].'"','ArticlesGrafic_formatge_columnes" value="'.$_GET['columnes_formatge_0'].'"','ArticlesGrafic_formatge_posicio_x" value="'.$_GET['posicio_x_formatge_0'].'"','ArticlesGrafic_formatge_posicio_y" value="'.$_GET['posicio_y_formatge_0'].'"','ArticlesGrafic_formatge_2_files" value="'.$_GET['files_formatge_1'].'"','ArticlesGrafic_formatge_2_columnes" value="'.$_GET['columnes_formatge_1'].'"','ArticlesGrafic_formatge_2_posicio_x" value="'.$_GET['posicio_x_formatge_1'].'"','ArticlesGrafic_formatge_2_posicio_y" value="'.$_GET['posicio_y_formatge_1'].'"','ArticlesGrafic_apilat_files" value="'.$_GET['files_apilat_0'].'"','ArticlesGrafic_apilat_columnes" value="'.$_GET['columnes_apilat_0'].'"','ArticlesGrafic_apilat_posicio_x" value="'.$_GET['posicio_x_apilat_0'].'"','ArticlesGrafic_apilat_posicio_y" value="'.$_GET['posicio_y_apilat_0'].'"','ArticlesGrafic_donut_files" value="'.$_GET['files_donut_0'].'"','ArticlesGrafic_donut_columnes" value="'.$_GET['columnes_donut_0'].'"','ArticlesGrafic_donut_posicio_x" value="'.$_GET['posicio_x_donut_0'].'"','ArticlesGrafic_donut_posicio_y" value="'.$_GET['posicio_y_donut_0'].'"','ArticlesGrafic_combinat_files" value="'.$_GET['files_combinat_0'].'"','ArticlesGrafic_combinat_columnes" value="'.$_GET['columnes_combinat_0'].'"','ArticlesGrafic_combinat_posicio_x" value="'.$_GET['posicio_x_combinat_0'].'"','ArticlesGrafic_combinat_posicio_y" value="'.$_GET['posicio_y_combinat_0'].'"','ArticlesGrafic_combinat_2_files" value="'.$_GET['files_combinat_1'].'"','ArticlesGrafic_combinat_2_columnes" value="'.$_GET['columnes_combinat_1'].'"','ArticlesGrafic_combinat_2_posicio_x" value="'.$_GET['posicio_x_combinat_1'].'"','ArticlesGrafic_combinat_2_posicio_y" value="'.$_GET['posicio_y_combinat_1'].'"','ArticlesGrafic_combinat_3_files" value="'.$_GET['files_combinat_2'].'"','ArticlesGrafic_combinat_3_columnes" value="'.$_GET['columnes_combinat_2'].'"','ArticlesGrafic_combinat_3_posicio_x" value="'.$_GET['posicio_x_combinat_2'].'"','ArticlesGrafic_combinat_3_posicio_y" value="'.$_GET['posicio_y_combinat_2'].'"','ArticlesGrafic_candeles_files" value="'.$_GET['files_candeles_0'].'"','ArticlesGrafic_candeles_columnes" value="'.$_GET['columnes_candeles_0'].'"','ArticlesGrafic_candeles_posicio_x" value="'.$_GET['posicio_x_candeles_0'].'"','ArticlesGrafic_candeles_posicio_y" value="'.$_GET['posicio_y_candeles_0'].'"','ArticlesGrafic_rosa_files" value="'.$_GET['files_rosa_0'].'"','ArticlesGrafic_rosa_columnes" value="'.$_GET['columnes_rosa_0'].'"','ArticlesGrafic_rosa_posicio_x" value="'.$_GET['posicio_x_rosa_0'].'"','ArticlesGrafic_rosa_posicio_y" value="'.$_GET['posicio_y_rosa_0'].'"','ArticlesGrafic_dispersio_files" value="'.$_GET['files_dispersio_0'].'"','ArticlesGrafic_dispersio_columnes" value="'.$_GET['columnes_dispersio_0'].'"','ArticlesGrafic_dispersio_posicio_x" value="'.$_GET['posicio_x_dispersio_0'].'"','ArticlesGrafic_dispersio_posicio_y" value="'.$_GET['posicio_y_dispersio_0'].'"','ArticlesGrafic_collocacio_files" value="'.$_GET['files_collocacio_0'].'"','ArticlesGrafic_collocacio_columnes" value="'.$_GET['columnes_collocacio_0'].'"','ArticlesGrafic_collocacio_posicio_x" value="'.$_GET['posicio_x_collocacio_0'].'"','ArticlesGrafic_collocacio_posicio_y" value="'.$_GET['posicio_y_collocacio_0'].'"','</div></div><div class="control-group"><label class="control-label"></label>
<div class="controls"><a class="btn btn-success" onclick="$(\'#action_type\').val(\'confirm\')');
		echo  str_replace('NaN','',str_replace('undefined','',str_replace($array_text_antic, $array_text_nou,str_replace($array_text_pre_variables, $array_text_variables, $html))));
	}else{
	
		
			$valor_activat = $_GET['key']['articles.activat'];
		if($valor_activat=='' || $valor_activat=='0'){
			echo  str_replace('value="0" type="radio"', 'value="0" type="radio" checked="checked"', str_replace($array_text_antic, $array_text_nou,$html));
		}else{
			echo  str_replace($array_text_antic, $array_text_nou, $html);
		}
	}
	
	

?>
    <script type="text/javascript">
	<?php
	if($tipus=='index' && $crear_dash == 'ok'){
		echo 'window.location.href=\'//www.impulsabalears.org/imonitor/example/example_02_change_theme.php\';';
	}
	?>
		
	function enviar_alerta(id){
		//$('#a9d24446cc1e471bf68005f34aa199e18f46287f').submit();
		
		var text = $("#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesDescripcio_actualitzacio").val();
		if (text !=""){
			$.ajax({
				type: "POST",
				url: "enviar.php",
				data: "idDash="+ id + "&text="+text,
				success: function(result) {
					//alert(result);
						if (result=="ok") {
							alert('Mail enviat correctament.'); 
							$('#action_type').val('confirm'); $('#a9d24446cc1e471bf68005f34aa199e18f46287f').submit();
						}
						
						//top.location.href='//www.impulsabalears.org/index.php/recursos/i-monitores/i-global';
						//document.location="resultats.php?id="+result;
						//parent.document.location.href='//impulsabalears.org/index.php/recursos/i-aplicaciones/i-rating/posicionador-de-rentabilidad/resultados/index.php?id_form='+result+'&visible=r'
					}
			});
		}else alert("Falta descripció per el sistema d'alertes");
			

	}

function loadIframe(iframeName, url) {
	var $iframe = $('#' + iframeName);
	if ( $iframe.length ) {
		$iframe.attr('src',url);   
		return false;
	}
	return true;
}

var usuari = "<?php echo $usuari;?>";
$("#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesModificat_per").val(usuari);
var data_avui = "<?php echo date("d-m-Y");?>";
$("#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesArticle_date").val(data_avui);


$("input").attr("placeholder","");
$("textarea").attr("placeholder","").css('width','98%');

  
  
$(document).ready(function(){
    $("#a9d24446cc1e471bf68005f34aa199e18f46287f_search_show").click(); 
	$("#a9d24446cc1e471bf68005f34aa199e18f46287f_search_hide").css('display','none');
	$(".well").css('width','1100px');
   	setTimeout(function() {$("#guardar_canvis").click();}, 200);
	setTimeout(function() {$("#esborrar_dash").click();}, 200);
	setTimeout(function() {$("#camps_rosa").css('display','none');}, 20);
});
var table = $("table tbody");

    table.find('tr').each(function (i) {
        var $tds = $(this).find('td'),
            valor_td = $tds.eq(5).text();
           if(valor_td==''){
		   	$tds.eq(5).append('<span style=" color:#ff0000">No</span>');
		   }
        // do something with productId, product, Quantity
        //alert(valor_td);
    });
	
<?php
for($i=1;$i<4;$i++){
	echo '$("textarea[id^=\'a9d24446cc1e471bf68005f34aa199e18f46287fArticlesSelector_'.$i.'_linia_\']").mouseover(function() {
   $(this).attr("title",$(\'#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesSelector_'.$i.'_linia_noms\').val().split(",").join("\n"));
});';
}
for($i=1;$i<4;$i++){
	echo '$("textarea[id^=\'a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_selector_'.$i.'\']").mouseover(function() {
   $(this).attr("title",$(\'#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_linia_2_selector_'.$i.'_linia_noms\').val().split(",").join("\n"));
});';
}
for($i=1;$i<4;$i++){
	echo '$("textarea[id^=\'a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_selector_'.$i.'\']").mouseover(function() {
   $(this).attr("title",$(\'#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_selector_'.$i.'_noms_series\').val().split(",").join("\n"));
});';
}
for($i=1;$i<4;$i++){
	echo '$("textarea[id^=\'a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_selector_'.$i.'\']").mouseover(function() {
   $(this).attr("title",$(\'#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_2_selector_'.$i.'_noms_series\').val().split(",").join("\n"));
});';
}
for($i=1;$i<4;$i++){
	echo '$("textarea[id^=\'a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_selector_'.$i.'\']").mouseover(function() {
   $(this).attr("title",$(\'#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_combinat_3_selector_'.$i.'_noms_series\').val().split(",").join("\n"));
});';
}
for($i=1;$i<3;$i++){
	echo '$("textarea[id^=\'a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_selector_'.$i.'\']").mouseover(function() {
   $(this).attr("title",$(\'#a9d24446cc1e471bf68005f34aa199e18f46287fArticlesGrafic_donut_selector_'.$i.'_noms_opcio\').val().split(",").join("\n"));
});';
}
?>



</script>

<style type="text/css">
.modal-content {
  /* Bootstrap sets the size of the modal in the modal-dialog class, we need to inherit it */
  width:inherit;
  height:inherit;
  /* To center horizontally */
  margin: 0 auto;
}
.modal-content-print {
  /* Bootstrap sets the size of the modal in the modal-dialog class, we need to inherit it */
  width:1130px;
  height:980px;
  background-color:#fff;
  /* To center horizontally */
  margin-left:-25px;
}
</style>

<?php 
	//Cream popup per consultar els usuaris subscrits al factor crític
	if ($tipus=="form") {
		if ($idioma == 2) {
			
			$usuaris_subscrits = $mysqli->query("select impulsa_users.name, impulsa_users.username,impulsa_users.email 
												from impulsa_users 
												inner join monitor_subscripcions 
													on monitor_subscripcions.userID = impulsa_users.id
												where monitor_subscripcions.fc = ".$id_element."
													and monitor_subscripcions.idioma = 2");	
		}else {
			$usuaris_subscrits = $mysqli->query("select impulsa_users.name, impulsa_users.username,impulsa_users.email 
												from impulsa_users 
												inner join monitor_subscripcions 
													on monitor_subscripcions.userID = impulsa_users.id
												where monitor_subscripcions.fc_ca = ".$id_element."
													and monitor_subscripcions.idioma = 1");		
		}
	?>
	<div class="modal fade" id="modal_usuaris" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="vertical-alignment-helper">
			<div class="modal-dialog vertical-align-center">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"></span>

						</button>
						 <h4 class="modal-title" id="myModalLabel">Usuaris subscrits</h4>

					</div>
					<div class="modal-body">
						<?php
						if (mysqli_num_rows($usuaris_subscrits)>0) {
							echo "<ul>";
							while ($row = mysqli_fetch_assoc($usuaris_subscrits)) {
								echo "<li>".$row["email"]." · " . $row["name"] ."</li>";
							}
							echo "</ul>";
						}else {
							echo "No hi ha usuaris subscrits";
						}
						
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	}
?>

</body>
</html>
