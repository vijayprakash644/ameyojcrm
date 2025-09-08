<?php
/*
 * PHPExcel
 *
 * see : http://c-brains.jp/blog/wsg/09/09/10-130907.php
 */
ini_set('include_path', get_include_path() . PATH_SEPARATOR . VENDORS. "phpexcel" . DS . "Classes");

/** Main Class */
require_once 'Classes/PHPExcel.php';

/** IO Class */
require_once 'Classes/PHPExcel/IOFactory.php';

//require_once 'Classes/PHPExcel/Chart.php';

//add by morishita. BIODATA�̃e���v���[�g�ǂݍ��݃t�B���^
//require_once 'bio_data_read_filter.php';

?>
