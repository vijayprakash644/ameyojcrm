<?php
App::uses('AppModel', 'Model');
/**
 * User Model
 *
 */
App::uses('Sanitize', 'Utility');

class Import extends AppModel {
	public $useTable = false;

	public $validate = array(
		'result' => array(
			'notEmpty' => array(
				'rule' => array('notEmpty'),
				'message' => '顧客データは必須です。選択してください。',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
	);


    public function saveAllAtOnce($data,$type) {
		//$this->log($data,LOG_DEBUG);
		if(count($data) > 0 && !empty($data[0])) {

			//$data = Sanitize::clean($data);
            $value_array = array();
			$fields = array_keys($data[0]);

			//$this->log("Count:".count($data),LOG_DEBUG);
			$count = count($data);
			$i = 0;
			$j = 0;
			$rec = 0;

			//合計レコードが1000件以下の場合、
			if ($count <= 1000){
				$cnt = 1;
				$j =count($data);
			}else{
				$cnt = ceil($count/1000);
				$j = 1000;
			}
			//$this->log("cnt:".$cnt,LOG_DEBUG);

			//新規名簿タイプの場合
			if($type == 1){

				while ($i < $cnt){

					$value_array = array();

					//端数の処理
					if ($i == ($cnt-1) && $cnt > 1){
						$j = $count;
						//$this->log("j2:".$j,LOG_DEBUG);
					}

					//$this->log("i:".$i,LOG_DEBUG);
					//$this->log("j:".$j,LOG_DEBUG);
					//$this->log("rec:".$rec,LOG_DEBUG);

					for ($rec;$rec<$j;$rec++){

						$value_array[] = "('" . $data[$rec]['disp_no']. "'";
						$value_array[] = "'" . $data[$rec]['name_kj']. "'";
						$value_array[] = "'" . $data[$rec]['name_kn']. "'";
						$value_array[] = "'" . $data[$rec]['zip_cd']. "'";
						$value_array[] = "'" . str_replace(array("'",""), '', $data[$rec]['addr1']). "'";
						$value_array[] = "'" . str_replace(array("'",""), '', $data[$rec]['addr2']). "'";
						//$value_array[] = "'" . str_replace(array("'",""), '', $data[$rec]['addr3']). "'";
						$value_array[] = "'" . $data[$rec]['tel']. "'";
						$value_array[] = "'" . $data[$rec]['tel_only']. "'";
						//$value_array[] = "'" . $data[$rec]['birth']. "'";
						$value_array[] = "'" . $data[$rec]['phone']. "'";
						$value_array[] = "'" . $data[$rec]['phone_only']. "'";
						//$value_array[] = "'" . $data[$rec]['sex']. "'";
						$value_array[] = "'" . $data[$rec]['ex1']. "'";
						$value_array[] = "'" . $data[$rec]['ex2']. "'";
						$value_array[] = "'" . $data[$rec]['ex3']. "'";
						$value_array[] = "'" . $data[$rec]['created']. "'";
						$value_array[] = "'" . $data[$rec]['created_user_id']. "'";
						$value_array[] = "'" . $data[$rec]['updated']. "'";
						$value_array[] = "'" . $data[$rec]['updated_user_id']. "')";
					}
					$sql = " INSERT INTO customers (" . implode(', ', $fields) . ") VALUES " . implode(',', $value_array);
					$sql.= " ON DUPLICATE KEY UPDATE ";
					$sql.= " disp_no = VALUES(disp_no), ";
					$sql.= " zip_cd = VALUES(zip_cd), ";
					$sql.= " addr1 = VALUES(addr1), ";
					$sql.= " addr2 = VALUES(addr2), ";
					//$sql.= " addr3 = VALUES(addr3), ";
					$sql.= " name_kj = VALUES(name_kj), ";
					$sql.= " name_kn = VALUES(name_kn), ";
					$sql.= " tel = VALUES(tel), ";
					$sql.= " tel_only = VALUES(tel_only), ";
					$sql.= " phone = VALUES(phone), ";
					$sql.= " phone_only = VALUES(phone_only), ";
					$sql.= " ex1 = VALUES(ex1), ";
					$sql.= " ex2 = VALUES(ex2), ";
					$sql.= " ex3 = VALUES(ex3), ";
					//$sql.= " birth = VALUES(birth), ";
					//$sql.= " sex = VALUES(sex), ";
					$sql.= " created = VALUES(created), ";
					$sql.= " created_user_id = VALUES(created_user_id), ";
					$sql.= " updated = VALUES(updated), ";
					$sql.= " updated_user_id = VALUES(updated_user_id) ";

					$this->log("sql:".$sql,LOG_DEBUG);
					$this->log("memory:".memory_get_usage(true),LOG_DEBUG);


					//クエリ実行
					$this->query($sql);


					//SQLを初期化
					//$sql=null;
					//$value_array[] = array();

					$j = $j + 1000;
					$i++;
				}
				return true;
			}

			//オーナータイプの場合
			else if($type == 2){

				while ($i < $cnt){

					//端数の処理
					if ($i == ($cnt-1) && $cnt > 1){
						$j = $count;
					}

					for ($rec;$rec<$j;$rec++){
						$value_array[] = "('" . $data[$rec]['name_kj']. "'";
						$value_array[] = "'" . str_replace(array("'",""), '', $data[$rec]['addr1']). "'";
						$value_array[] = "'" . str_replace(array("'",""), '', $data[$rec]['addr3']). "'";
						$value_array[] = "'" . $data[$rec]['build']. "'";
						$value_array[] = "'" . $data[$rec]['tel']. "'";
						$value_array[] = "'" . $data[$rec]['phone']. "'";
						$value_array[] = "'" . $data[$rec]['created']. "'";
						$value_array[] = "'" . $data[$rec]['created_user_id']. "'";
						$value_array[] = "'" . $data[$rec]['updated']. "'";
						$value_array[] = "'" . $data[$rec]['updated_user_id']. "')";
					}
					$sql = " INSERT INTO customers (" . implode(', ', $fields) . ") VALUES " . implode(',', $value_array);
					$sql.= " ON DUPLICATE KEY UPDATE ";
					$sql.= " name_kj = VALUES(name_kj), ";
					$sql.= " addr1 = VALUES(addr1), ";
					$sql.= " addr3 = VALUES(addr3), ";
					$sql.= " build = VALUES(build), ";
					$sql.= " tel = VALUES(tel), ";
					$sql.= " phone = VALUES(phone), ";
					$sql.= " created = VALUES(created), ";
					$sql.= " created_user_id = VALUES(created_user_id),  ";
					$sql.= " updated = VALUES(updated), ";
					$sql.= " updated_user_id = VALUES(updated_user_id) ";

					//クエリ実行
					$this->query($sql);
					$j = $j + 1000;
					$i++;
				}
				return true;
			}

			//連番タイプの場合
			else if($type == 3){

				while ($i < $cnt){

					//端数の処理
					if ($i == ($cnt-1) && $cnt > 1){
						$j = $count;
					}

					for ($rec;$rec<$j;$rec++){
						$value_array[] = "('" . $data[$rec]['company_name']. "'";
						$value_array[] = "'" . $data[$rec]['tel']. "'";
						$value_array[] = "'" . $data[$rec]['tel_only']. "'";
						$value_array[] = "'" . $data[$rec]['created']. "'";
						$value_array[] = "'" . $data[$rec]['created_user_id']. "'";
						$value_array[] = "'" . $data[$rec]['updated']. "'";
						$value_array[] = "'" . $data[$rec]['updated_user_id']. "')";
					}
					$sql = " INSERT INTO customers (" . implode(', ', $fields) . ") VALUES " . implode(',', $value_array);
					$sql.= " ON DUPLICATE KEY UPDATE ";
					$sql.= " company_name = VALUES(company_name), ";
					$sql.= " tel = VALUES(tel), ";
					$sql.= " tel_only = VALUES(tel_only), ";
					$sql.= " created = VALUES(created), ";
					$sql.= " created_user_id = VALUES(created_user_id),  ";
					$sql.= " updated = VALUES(updated), ";
					$sql.= " updated_user_id = VALUES(updated_user_id) ";

					//クエリ実行
					$this->query($sql);
					$j = $j + 1000;
					$i++;
				}
				return true;
			}
		}

		//$this->log("取込データ件数0",LOG_DEBUG);
		return false;
	}

}