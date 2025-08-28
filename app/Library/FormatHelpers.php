<?php
class FormatHelpers
{
	static function toCurrency($numero, $decimales = 0, $mil_sep = ',', $dec_sep = '.', $curr_sign = '$'){
		if(!is_numeric($numero)) dd($numero);
		return $curr_sign . '' . number_format ( floatval($numero), $decimales, $dec_sep, $mil_sep );
	}

	static function toNumber($numero, $decimales = 0, $mil_sep = ',', $dec_sep = '.'){
		return number_format(floatval($numero), $decimales, $dec_sep, $mil_sep );
	}

	static function formatDate($timestamp, $formato = '%Y-%m-%d'){

		$resp = "";
		setlocale(LC_TIME, 'es_ES');
		if(!is_int($timestamp))
		{
			//$resp .= $timestamp . " - ";
			$timestamp = strtotime($timestamp);
		}
		$resp .= strftime( $formato, $timestamp );
		return $resp;
	}

	static function htmlTextToWord($text){
		$texto = str_replace(array("\n", "\r"), '', $text);
		$texto = str_replace(array('&lt;', '&gt;', '&amp;'), array('_lt_', '_gt_', '_amp_'), $texto);
		$texto = html_entity_decode($texto, ENT_QUOTES, 'UTF-8');
		$texto = str_replace('&', '&amp;', $texto);
		$texto = str_replace(array('_lt_', '_gt_', '_amp_'), array('&lt;', '&gt;', '&amp;'), $texto);
		$texto = str_replace('<br />', '<w:br />', $texto);
		$texto = str_replace('<br/>', '<w:br />', $texto);
		$texto = str_replace('<br>', '<w:br />', $texto);
		$texto = str_replace('<br >', '<w:br />', $texto);
		//echo $texto;
		//$texto = str_replace(PHP_EOL, '<w:br />', $texto);
		$texto = strip_tags($texto,'<w:br>');
		return $texto;
	}

	static function accNumber($acc){
		$str = '';
		$acc = str_replace(' ', '', $acc);
		$leng = strlen($acc);
		if($leng == 16){
			$str = substr($acc, 0, 4) . ' ' . substr($acc, 4, 4) . ' ' . substr($acc, 8, 4) . ' ' . substr($acc, 12, 4);
		}
		elseif($leng == 15){
			$str = substr($acc, 0, 3) . ' ' . substr($acc, 3, 4) . ' ' . substr($acc, 7, 4) . ' ' . substr($acc, 11, 4);
		}
		else{
			$str = $acc;
		}

		return $str;
	}
}
