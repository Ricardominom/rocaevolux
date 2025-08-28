<?php
namespace App\Library;

class FormHelpers
{

	public static function render( $ids )
	{
 		//$row = $this->model->find($id);
 		$sql = \DB::table('tb_forms')->where('formID',$ids)->get();
 		if(count($sql) <= 0)
 			return ' Form is not exits';

 		$row = $sql[0];	
		$configuration = json_decode($row->configuration,true);
		$template = base_path().'/resources/views/core/forms/forms/';
		if(file_exists($template .'/form-'.$row->formID.'.blade.php'))
		{
			return view('core.forms.forms.form-'.$row->formID);

		} else {

			return 'Form is not exists';
		}			

	}


	public static function  validateForm( $forms )
	{
		$rules = array();
		foreach($forms as $form)
		{
			if($form['required']== '' || $form['required'] !='0')
			{
				$rules[$form['field']] = 'required';
			} elseif ($form['required'] == 'alpa'){
				$rules[$form['field']] = 'required|alpa';
			} elseif ($form['required'] == 'alpa_num'){
				$rules[$form['field']] = 'required|alpa_num';					
			} elseif ($form['required'] == 'alpa_dash'){
				$rules[$form['field']]='required|alpa_dash';																
			} elseif ($form['required'] == 'email'){
				$rules[$form['field']] ='required|email';
			} elseif ($form['required'] == 'numeric'){
				$rules[$form['field']] = 'required|numeric';		
			} elseif ($form['required'] == 'date'){
				$rules[$form['field']]='required|date';
			} else if($form['required'] == 'url'){
				$rules[$form['field']] = 'required|active_url';
			} else {
	
				if( $form['type'] =='file')
				{
					if(!is_null(Input::file($form['field'])))
					{

						if($form['option']['upload_type'] =='image')
						{
							$rules[$form['field']] = 'mimes:jpg,jpeg,png,gif,bmp';
						} else {
							if($form['option']['image_multiple'] != '1')
							{
								$rules[$form['field']] = 'mimes:zip,csv,xls,doc,docx,xlsx';
							} 
							
						}						
					}

				}

			}										
		}	
		return $rules ;
	}	

	static public function validatePost( $request ,  $str )
	{	
		
		$data = array();
		foreach($str as $f){
			$field = $f['field'];
			// Update for V5.1.5 issue on Autofilled createOn and updatedOn fields
			if($field == 'createdOn') $data['createdOn'] = date('Y-m-d H:i:s');
            if($field == 'updatedOn') $data['updatedOn'] = date('Y-m-d H:i:s');
			if($f['view'] ==1) 
			{
				if($f['type'] =='textarea_editor' || $f['type'] =='textarea')
				{
					// Handle Text Editor 
					$content = (isset($_POST[$field]) ? $_POST[$field] : '');
					 $data[$field] = $content;
				} else {
					// Handle text Input
					if(isset($_POST[$field]))
					{
						$data[$field] = $_POST[$field];				
					}
					// Handle FILE OR IMAGE Upload 
					if($f['type'] =='file')
					{	
						$files ='';	
						if($f['option']['upload_type'] =='file')
						{

							if(isset($f['option']['image_multiple']) && $f['option']['image_multiple'] ==1)
							{								
								if(isset($_POST['curr'.$field]))
								{
									$curr =  '';
									for($i=0; $i<count($_POST['curr'.$field]);$i++)
									{
										$files .= $_POST['curr'.$field][$i].',';
									}
								}	

								if(!is_null(Input::file($field)))
								{

									$destinationPath = '.'. $f['option']['path_to_upload']; 	
									foreach($_FILES[$field]['tmp_name'] as $key => $tmp_name ){
									 	$file_name = $_FILES[$field]['name'][$key];
										$file_tmp =$_FILES[$field]['tmp_name'][$key];
										if($file_name !='')
										{
											move_uploaded_file($file_tmp,$destinationPath.'/'.$file_name);
											$files .= $file_name.',';

										}
										
									}
									
									if($files !='')	$files = substr($files,0,strlen($files)-1);	
								}	
								$data[$field] = $files;													

							} else {
							
								if(!is_null(Input::file($field)))
								{								

									$file = Input::file($field); 
								 	$destinationPath = '.'. $f['option']['path_to_upload']; 
									$filename = $file->getClientOriginalName();
									$extension =$file->getClientOriginalExtension(); //if you need extension of the file
									$rand = rand(1000,100000000);
									$newfilename = strtotime(date('Y-m-d H:i:s')).'-'.$rand.'.'.$extension;
									$uploadSuccess = $file->move($destinationPath, $newfilename);
									if( $uploadSuccess ) {
									   $data[$field] = $newfilename;
									}
								}	 
							}	

						} else {

							if(!is_null(Input::file($field)))
							{

								$file = Input::file($field); 
							 	$destinationPath = '.'. $f['option']['path_to_upload']; 
								$filename = $file->getClientOriginalName();
								$extension =$file->getClientOriginalExtension(); //if you need extension of the file
								$rand = rand(1000,100000000);
								$newfilename = strtotime(date('Y-m-d H:i:s')).'-'.$rand.'.'.$extension;


								$uploadSuccess = $file->move($destinationPath, $newfilename);


								 if($f['option']['resize_width'] != '0' && $f['option']['resize_width'] !='')
								 {
								 	if( $f['option']['resize_height'] ==0 )
									{
										$f['option']['resize_height']	= $f['option']['resize_width'];
									}
								 	$orgFile = $destinationPath.'/'.$newfilename;
									 \SiteHelpers::cropImage($f['option']['resize_width'] , $f['option']['resize_height'] , $orgFile ,  $extension,	 $orgFile)	;						 
								 }
								 
								if( $uploadSuccess ) {
								   $data[$field] = $newfilename;
								} 


							} else {
								unset($data[$field]);
							}	

						}

					}	

					// Handle Checkbox input 
					if($f['type'] =='checkbox')
					{
						if(isset($_POST[$field]))
						{
							$data[$field] = implode(",",$_POST[$field]);
						} else {
							$data[$field] = '0';	
						}
					}
					// Handle Date 				
					if($f['type'] =='date')
					{
						$data[$field] = date("Y-m-d",strtotime($request->input($field)));
					}

					// Handle Date 				
					if($f['type'] =='date_time')
					{
						$data[$field] = date("Y-m-d H:i:s",strtotime($request->input($field)));
					}

					
					// if post is seelct multiple						
					if($f['type'] =='select')
					{
						if( isset($f['option']['select_multiple']) &&  $f['option']['select_multiple'] ==1 )
						{
							$multival = (is_array($_POST[$field]) ? implode(",",$_POST[$field]) :  $_POST[$field]); 
							$data[$field] = $multival;
						} else {
							$data[$field] = $_POST[$field];
						}	
					}									
					
				}	 						

			}	
		}
		

		/* Added for Compatibility laravel 5.2 */
		$values = array();
		foreach($data as $key=>$val)
		{
			if($val !='') $values[$key] = $val;
		}			
		return $values;
	}


	public static function javascriptForms( $forms  )
	{
		$f = '';
		foreach($forms as $form){
			if($form['view'] != 0)
			{			
				if(preg_match('/(select)/',$form['type'])) 
				{
					if($form['option']['opt_type'] == 'external') 
					{
						$table 	=  $form['option']['lookup_table'] ;
						$val 	=  $form['option']['lookup_value'];
						$key 	=  $form['option']['lookup_key'];
						$lookey = '';
						if($form['option']['is_dependency']) $lookey .= $form['option']['lookup_dependency_key'] ;
						$f .= self::createPreCombo( $form['field'] , $table , $key , $val , $lookey  );
							
					}
									
				}
				
			}	
		
		}
		return $f;	
	
	}
	
	public static function createPreCombo( $field , $table , $key ,  $val ,$lookey = null)
	{


		
		$parent = null;
		$parent_field = null;
		if($lookey != null)  
		{	
			$parent = " parent: '#".$lookey."',";
			$parent_field =  "&parent={$lookey}:";
		}	
		$pre_jCombo = "
		\$(\"#{$field}\").jCombo(\"{!! url('post/comboselect?filter={$table}:{$key}:{$val}') !!}$parent_field\",
		{ ".$parent." selected_value : '' });
		";	
		return $pre_jCombo;
	}

	public static function createNomForm($formdata){
		$block = "<form method='post' action='" . url('nom/save/' . session()->getId() ) . "'>";
		$block .= FormHelpers::processNomFormContent($formdata['contenido']);
		$block .= FormHelpers::buildBotomForm($formdata);
		$block .= "</form>";
		return $block;
	}

	public static function processNomFormContent($content){

		$cont = '';

		foreach ($content as $c) {
			switch ($c['tipo']) {
				case 'seccion':
					$cont .= FormHelpers::buildNomSection($c);
					break;
				case 'texto':
					$cont .= FormHelpers::buildNomTexto($c);
					break;
				case 'pregunta':
					$cont .= FormHelpers::buildNomPregunta($c);
					break;
				default:
					$cont .= '';
					break;
			}
		}

		return $cont;
	}

	public static function buildNomSection($data){

		$id = (isset($data['id']) && !empty($data['id'])) ? $data['id'] : '';
		$class = (isset($data['class']) && !empty($data['class'])) ? $data['class'] : '';
		$titulo = (isset($data['titulo']) && !empty($data['titulo'])) ? $data['titulo'] : '';
		$block = "<h3>$titulo</h3>";
		$block .= "<fieldset class='section $class' id='$id' >";
		
		if(isset($data['contenido']) && !empty($data['contenido']))
		{
			$block .= FormHelpers::processNomFormContent($data['contenido']);
		}

		$block .= "</fieldset>";

		return $block;
	}

	public static function buildNomTexto($data){

		$id = (isset($data['id']) && !empty($data['id'])) ? $data['id'] : '';
		$class = (isset($data['class']) && !empty($data['class'])) ? $data['class'] : '';
		$texto = (isset($data['string']) && !empty($data['string'])) ? $data['string'] : '';

		$block = "<p id='$id' class='texto $class'>$texto</p>";

		return $block;
	}

	public static function buildNomPregunta($data){

		$id = (isset($data['id']) && !empty($data['id'])) ? $data['id'] : '';
		$class = (isset($data['class']) && !empty($data['class'])) ? $data['class'] : '';
		$texto = (isset($data['string']) && !empty($data['string'])) ? $data['string'] : '';
		$formato = (isset($data['formato']) && !empty($data['formato'])) ? $data['formato'] : 'input';
		
		switch ($formato) {
			case 'opcion_multiple':
				$field = FormHelpers::buildNomRadio($data);
				break;
			case 'sino':
				$field = FormHelpers::buildNomSiNo($data);
				break;
			case 'select':
				$field = FormHelpers::buildNomSelect($data);
				break;
			case 'seleccion_multiple':
				$field = FormHelpers::buildNomCheckbox($data);
				break;
			default: // input y no contempladas
				$field = FormHelpers::buildNomInput($data);
				break;
		}

		$block = "<div id='box_preg_$id' class='pregunta $formato $class'><label class='string_pregunta'>$texto</label>$field</div>";

		return $block;

	}

	public static function buildNomInput($data){

		$attr = (isset($data['attr']) && !empty($data['attr'])) ? $data['attr'] : array('id'=>'');
		if(isset($data['id']) && !empty($data['id'])){
			$attr['id'] = (is_int($data['id'])) ? ('pregunta_' . $data['id']) : $data['id'];
		}
		if(isset($data['required']) && $data['required'] === true ){
			$attr['class'] = 'required';
		}
		
		$block = "<input type='text' name='" . $attr['id'] . "' ";
		foreach ($attr as $k => $v) {
			$block .= $k . "='" . $v . "' ";
		}
		$block .= " >";

		return $block;
	}

	public static function buildNomSiNo($data){

		$opciones = array(
			array(
				'label' => 'Si',
				'value'	=>	'1'
			),
			array(
				'label' => 'No',
				'value'	=>	'0'
			)
		);
		$data['opciones'] = $opciones;

		$block = FormHelpers::buildNomRadio($data);

		return $block;
	}

	public static function buildNomSelect($data){

	}

	public static function buildNomRadio($data){

		$attr = (isset($data['attr']) && !empty($data['attr'])) ? $data['attr'] : array();
		$name = '';
		if(isset($data['id']) && !empty($data['id'])){
			$name = $attr['id'] = (is_int($data['id'])) ? ('pregunta_' . $data['id']) : $data['id'];
		}
		if(isset($data['required']) && $data['required'] === true ){
			$attr['class'] = 'required';
		}
		
		$block = '<ul>';

		$id='';
		if(isset($attr['id']) && !empty($attr['id'])){
			$id = $attr['id'];
			unset($attr['id']);
		}

		$selected='';
		if(isset($attr['value']) && !empty($attr['value'])){
			$selected = $attr['value'];
			unset($attr['value']);
		}

		foreach ($data['opciones'] as $k => $o) {
			$l = $o['label'];
			$v = $o['value'];

			$block .= "<li><label for='$id" . '_' . $k . "'><input type='radio' name='$name' id='$id" . '_' . $k . "' ";

			foreach ($attr as $_k => $_v) {
				$block .= $_k . "='" . $_v . "' ";
			}
			$block .= ($v === $selected) ? " checked='checked' " : "";
			$block .= " value='$v' >$l</label></li>";
		}
		
		$block .= '</ul>';

		return $block;
	}

	public static function buildNomCheckbox($data){
		$attr = (isset($data['attr']) && !empty($data['attr'])) ? $data['attr'] : array();
		$name = '';
		if(isset($data['id']) && !empty($data['id'])){
			$name = $attr['id'] = (is_int($data['id'])) ? ('pregunta_' . $data['id']) : $data['id'];
			$name = $name . '[]';
		}
		if(isset($data['required']) && $data['required'] === true ){
			$attr['class'] = 'required';
		}
		
		$block = '<ul>';

		$id='';
		if(isset($attr['id']) && !empty($attr['id'])){
			$id = $attr['id'];
			unset($attr['id']);
		}

		$selected='';
		if(isset($attr['value']) && !empty($attr['value'])){
			$selected = $attr['value'];
			unset($attr['value']);
		}

		foreach ($data['opciones'] as $k => $o) {
			$l = $o['label'];
			$v = $o['value'];

			$block .= "<li><label for='$id" . '_' . $k . "'><input type='checkbox' name='$name' id='$id" . '_' . $k . "' ";

			foreach ($attr as $_k => $_v) {
				$block .= $_k . "='" . $_v . "' ";
			}
			$block .= ($v === $selected) ? " checked='checked' " : "";
			$block .= " value='$v' >$l</label></li>";
		}
		
		$block .= '</ul>';

		return $block;
	}

	public static function buildBotomForm($data){
		$id = (isset($data['idform']) && !empty($data['idform'])) ? $data['idform'] : '0';
		$block = "<div class='botomform' >";
		$block .= "<input type='hidden' name='formid' value='$id' />";
		//$block .= "<input type='submit' value='Guardar' />";

		$block .= "</div>";

		return $block;
	}

	public static function random_password($chars){
		$data = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz$&|.#()+-';
		return substr(str_shuffle($data), 0, $chars);
	}

}