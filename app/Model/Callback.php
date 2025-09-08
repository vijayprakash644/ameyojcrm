<?php
App::uses('AppModel', 'Model');
/**
 * Callback Model
 *
 */ 
class Callback extends AppModel {
	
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
		
		$sql = "SELECT * 		
				FROM `callbacks` AS `Callback` 	
				";
		$sql .= " ORDER BY 
					
					`Callback`.`created` desc";
		//$data = $this->query($sql);
		//return $data;
		return $sql;
	}
}
