<?php
App::uses('AppModel', 'Model');
/**
 * Customer Model
 *
 */
class Customer2 extends AppModel {
	var $name='Customer';
	public $validate = array(
		'disp_no' => array(
			'notEmpty' => array(
					'rule' => array('notEmpty'),
					'message' => 'No.は必須です。入力してください。',
					//'allowEmpty' => false,
					//'required' => false,
					//'last' => false, // Stop validation after this rule
					//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
			'tel_only' => array(
					'notEmpty' => array(
							'rule' => array('notEmpty'),
							'message' => '電話番号（-無）は必須です。入力してください。',
							//'allowEmpty' => false,
							//'required' => false,
							//'last' => false, // Stop validation after this rule
							//'on' => 'create', // Limit validation to 'create' or 'update' operations
					),
			),
	);
    //public $useTable = false;
	
		function paginate() {
			$extra = func_get_arg(6);
			$limit = func_get_arg(3);
			$page = func_get_arg(4);
			$order = func_get_arg(2);

			$sql = $extra['extra']['type'];
			if (count($order) > 0) {
				$strOrderSql = '';
				$numCnt = 0;
				foreach ($order as $key => $value) {
					$keys = explode('.', $key);
					$key = $keys[1];
					if ($numCnt > 0) {
						$strOrderSql .= ',' . $key . ' ' . $value;
					} else {
						$strOrderSql .= $key . ' ' . $value;
					}
					$numCnt++;
				}
				$sql .= ' ORDER BY ' . $strOrderSql;
			}

			$sql .= ' LIMIT ' . $limit;
			if ($page > 1){
				$sql .= ' OFFSET ' . ($limit * ($page - 1));
			}
	
			return $this->query($sql);
		}
	
		function paginateCount() {
			$extra = func_get_arg(2);
			return count($this->query(
				preg_replace(
					'/LIMIT \d+ OFFSET \d+$/u',
					'',
					$extra['extra']['type']
				)
			));
		}
		function checkUnique($data, $fields) { 
			if (!is_array($fields)) { 
				$fields = array($fields); 
			} 
			foreach($fields as $key) {
				$tmp[$key] = $this->data[$this->name][$key]; 
			}
			return $this->isUnique($tmp, false); 
		}
	/**
	 * 自作SQL ToDo一覧取得
	 */
	 public function getQuery($conditions=null){
		
		$sql = "SELECT 
					`Customer`.`id`, 
					`Customer`.`disp_no`, 
					`Customer`.`zip_cd`, 
					`Customer`.`addr1`, 
					`Customer`.`addr2`, 
					`Customer`.`addr3`, 
					`Customer`.`name_kj`, 
					`Customer`.`name_kn`, 
					`Customer`.`tel_only`, 
					`Customer`.`tel`, 
					`Customer`.`phone_only`, 
					`Customer`.`phone`, 
					`Customer`.`birth`, 
					`Customer`.`sex`, 
					`Customer`.`remark`, 
					`Customer`.`ex1`, 
					`Customer`.`ex2`, 
					`Customer`.`ex3`, 
					`Customer`.`created`,
					`Customer`.`created_user_id`, 
					`Customer`.`updated`, 
					`Customer`.`updated_user_id`, 
					`Customer`.`deleted`, 
					`Customer`.`deleted_user_id` 
				FROM `taruidb`.`customers` AS `Customer` 
				WHERE `Customer`.`deleted` is null 
				";

		//$this->log($conditions, 'debug');

		if (!empty($conditions)){
			//電話番号ハイフン無し
			$tel_only = $conditions['s_tel_only_cu'];
			if (isset($tel_only) && $tel_only <> ""){
				//$sql .= " and `Customer`.`tel_only` = '".$tel_only."' ";
				$sql .= " and (`Customer`.`tel_only` like '%".$tel_only."%' ";
				$sql .= " or `Customer`.`tel` like '%".$tel_only."%' ";
				$sql .= " or `Customer`.`phone_only` like '%".$tel_only."%' ";
				$sql .= " or `Customer`.`phone` like '%".$tel_only."%') ";
			}
			//氏名
			$name_kj = $conditions['s_name_kj_cu'];
			if (isset($name_kj) && $name_kj <> ""){
				$sql .= " and `Customer`.`name_kj` like '%".$name_kj."%' ";
			}
			//カナ
			$name_kn = $conditions['s_name_kn_cu'];
			if (isset($name_kn) && $name_kn <> ""){
				$sql .= " and `Customer`.`name_kn` like '%".$name_kn."%' ";
			}
			//性別
			/*$sex = $conditions['s_sex_cu'];
			if (isset($sex) && $sex <> ""){
				$sql .= " and `Customer`.`sex` = '".$sex."' ";
			}*/
			//生年月日
			/*$birth = $conditions['s_birth_cu'];
			if (isset($birth) && $birth <> ""){
				$sql .= " and `Customer`.`birth` = '".$birth."' ";
			}*/
			//No.
			$no = $conditions['s_no_cu'];
			if (isset($no) && $no <> ""){
				$sql .= " and `Customer`.`disp_no` like '%".$no."%' ";
			}
			//顧客ID
			$cid = $conditions['s_id_cu'];
			if (isset($cid) && $cid <> ""){
				$sql .= " and `Customer`.`id` like '%".$cid."%' ";
			}
			//住所
			$addr = $conditions['s_addr_cu'];
			if (isset($addr) && $addr <> ""){
				$sql .= " and (`Customer`.`addr1` like '%".$addr."%' ";
				$sql .= " or `Customer`.`addr2` like '%".$addr."%' ";
				$sql .= " or `Customer`.`addr3` like '%".$addr."%') ";
			}
			//登録日時
			$date = $conditions['s_date_from_create_cu'];
			if (!empty($date)){
				$sql .= " and `Customer`.`created` > '".$date."' ";
			}
			$date = $conditions['s_date_to_create_cu'];
			if (!empty($date)){
				$sql .= " and `Customer`.`created` < '".$date." 23:59:59.999' ";
			}
			/*
			//更新日時
			$date = $conditions['s_date_from_update_cu'];
			if (!empty($date)){
				$sql .= " and `Customer`.`updated` > '".$date."' ";
			}
			$date = $conditions['s_date_to_create_cu'];
			if (!empty($date)){
				$sql .= " and `Customer`.`updated` < '".$date."' ";
			}*/
			//故人名
			$ex1 = $conditions['s_ex1'];
			if (isset($ex1) && $ex1 <> ""){
				$sql .= " and `Customer`.`ex1` like '%".$ex1."%' ";
			}
			//葬儀場所
			$ex2 = $conditions['s_ex2'];
			if (isset($ex2) && $ex2 <> ""){
				$sql .= " and `Customer`.`ex2` like '%".$ex2."%' ";
			}
			//葬儀日
			$ex3 = $conditions['s_ex3'];
			if (isset($ex3) && $ex3 <> ""){
				$sql .= " and `Customer`.`ex3` like '%".$ex3."%' ";
			}

		}

		/*$sql .= " ORDER BY 
					`Customer`.`id` asc ";*/
		//$data = $this->query($sql);
		//return $data;
		return $sql;
	 }
}
