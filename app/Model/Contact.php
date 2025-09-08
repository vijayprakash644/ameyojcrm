<?php
App::uses('AppModel', 'Model');
/**
 * Contact Model
 *
 */
class Contact extends AppModel {

	public $validate = array(
			/*
			'detail' => array(
					'notEmpty' => array(
							'rule' => array('notEmpty'),
							'message' => '通話内容は必須です。入力してください。',
							//'allowEmpty' => false,
							//'required' => false,
							//'last' => false, // Stop validation after this rule
							//'on' => 'create', // Limit validation to 'create' or 'update' operations
					),
			),
			*/
			'status' => array(
					'notEmpty' => array(
							'rule' => array('notEmpty'),
							'message' => 'ステータスは必須です。選択してください。',
							//'allowEmpty' => false,
							//'required' => false,
							//'last' => false, // Stop validation after this rule
							//'on' => 'create', // Limit validation to 'create' or 'update' operations
					),
			),
	);


	public $belongsTo = array(
			'Customer'=>array(
					'className' => 'customers',
					'foreignKey'=> '',
					'type'=>'left',
					'conditions'=> array('Contact.customer_id = Customer.id'),
					'fields' => null ,
					'order'=> null ,
			),
	);

    //public $useTable = false;
	
	function paginate() {
		$extra = func_get_arg(6);
		$limit = func_get_arg(3);
		$page = func_get_arg(4);

		$sql = $extra['extra']['type'];
		$sql .= ' LIMIT ' . $limit;
		if ($page > 1){
			$sql .= ' OFFSET ' . ($limit * ($page - 1));
		}

		return $this->query($sql);
	}

	function paginateCount() {
		$extra = func_get_arg(2);
                 $conditions = $extra['extra']['conditions'];
//                   print_r($conditions); die;
                 
                 if(isset($conditions['s_tel_only']) || isset($conditions['s_name_kj']) || isset($conditions['s_name_kn']) || isset($conditions['s_addr']) || isset($conditions['s_created_user_id']) || isset($conditions['s_summary']) || isset($conditions['s_detail']) || isset($conditions['s_status']) || isset($conditions['s_date_from_create']) || isset($conditions['s_date_from_update']) || isset($conditions['s_date_to_create']) || isset($conditions['s_date_to_update'])  ){
		return count($this->query(
                                  preg_replace(
                                '/LIMIT \d+ OFFSET \d+$/u',
                                '',
                                $extra['extra']['type']
                        )

		)); }
                else 
                 return 150000;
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
		
		$sql = "SELECT `Contact`.`id`, 
					`Contact`.`customer_id`, 
					`Contact`.`status`, 
					`Contact`.`product`,
					`Contact`.`summary`,
					`Contact`.`queue_name`,
					`Contact`.`detail`, 
					`Contact`.`remark`, 
					`Contact`.`created`, 
					`Contact`.`created_user_id`, 
					`Contact`.`updated`, 
					`Contact`.`updated_user_id`, 
					`Contact`.`deleted`, 
					`Contact`.`deleted_user_id`, 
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
				FROM `contacts` AS `Contact` 
				left JOIN `customers` AS `Customer` 
				ON (`Contact`.`customer_id` = `Customer`.`id`) 
				WHERE `Contact`.`deleted` is null 
				";


		//$this->log($conditions, 'debug');

		if (!empty($conditions)){
			//電話番号ハイフン無し
			if (isset($conditions['s_tel_only']) && $conditions['s_tel_only'] <> ""){
				//$sql .= " and `Customer`.`tel_only` = '".$conditions['s_tel_only']."' ";
				$sql .= " and (`Customer`.`tel_only` like '%".$conditions['s_tel_only']."%' ";
				$sql .= " or `Customer`.`tel` like '%".$conditions['s_tel_only']."%' ";
				$sql .= " or `Customer`.`phone_only` like '%".$conditions['s_tel_only']."%' ";
				$sql .= " or `Customer`.`phone` like '%".$conditions['s_tel_only']."%') ";
			}
			//氏名
			if (isset($conditions['s_name_kj']) && $conditions['s_name_kj'] <> ""){
				$sql .= " and `Customer`.`name_kj` like '%".$conditions['s_name_kj']."%' ";
			}
			//カナ
			if (isset($conditions['s_name_kn']) && $conditions['s_name_kn'] <> ""){
				$sql .= " and `Customer`.`name_kn` like '%".$conditions['s_name_kn']."%' ";
			}
			//性別
			/*if (isset($conditions['s_sex']) && $conditions['s_sex'] <> ""){
				$sql .= " and `Customer`.`sex` = '".$conditions['s_sex']."' ";
			}*/
			//住所
			if (isset($conditions['s_addr']) && $conditions['s_addr'] <> ""){
				$sql .= " and (`Customer`.`zip_cd` like '%".$conditions['s_addr']."%' ";
				$sql .= " or `Customer`.`addr1` like '%".$conditions['s_addr']."%' ";
				$sql .= " or `Customer`.`addr2` like '%".$conditions['s_addr']."%' ";
				$sql .= " or `Customer`.`addr3` like '%".$conditions['s_addr']."%') ";
			}
			//作業者
			if (isset($conditions['s_created_user_id']) && $conditions['s_created_user_id'] <> ""){
				$i = 0;
				$cnt = count($conditions['s_created_user_id']);
				for ($i = 0; $i < $cnt; $i++){
					if ($i==0){
						$sql .= " and ( `Contact`.`created_user_id` = '".$conditions['s_created_user_id'][$i]."' ";
					}else{
						$sql .= " or `Contact`.`created_user_id` = '".$conditions['s_created_user_id'][$i]."' ";
					}
				}
				$sql .= ")";
			}
			//ステータス
			if (isset($conditions['s_status']) && $conditions['s_status'] <> ""){
				$i = 0;
				$cnt = count($conditions['s_status']);
				for ($i = 0; $i < $cnt; $i++){
					if ($i==0){
						$sql .= " and ( `Contact`.`status` = '".$conditions['s_status'][$i]."' ";
					}else{
						$sql .= " or `Contact`.`status` = '".$conditions['s_status'][$i]."' ";
					}
				}
				$sql .= ")";
			}
			//概要
			if (!empty($conditions['s_summary'])){
				$sql .= " and `Contact`.`summary` like '%".$conditions['s_summary']."%'  ";
			}
			//対応内容
			if (!empty($conditions['s_detail'])){
				$sql .= " and `Contact`.`detail` like '%".$conditions['s_detail']."%'  ";
			}
			//登録日時
			if (!empty($conditions['s_date_from_create'])){
				$sql .= " and `Contact`.`created` > '".$conditions['s_date_from_create']."' ";
			}
			if (!empty($conditions['s_date_to_create'])){
				$sql .= " and `Contact`.`created` < '".$conditions['s_date_to_create']." 23:59:59.999' ";
			}
			//更新日時
			if (!empty($conditions['s_date_from_update'])){
				$sql .= " and `Contact`.`updated` > '".$conditions['s_date_from_update']."' ";
			}
			if (!empty($conditions['s_date_to_update'])){
				$sql .= " and `Contact`.`updated` < '".$conditions['s_date_to_update']." 23:59:59.999' ";
			}
		}

		$sql .= " ORDER BY `Contact`.`updated` desc, `Contact`.`created` ";
		//$data = $this->query($sql);
		//return $data;
		return $sql;
	}
}
