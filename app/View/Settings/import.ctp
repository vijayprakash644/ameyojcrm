<table>
<?php echo $this->Html->tableHeaders(
	$data[0],
	array('style'=>'color:#00066; background-color:#AAAAFF'),
	array()
); 
array_shift($data);
echo $this->Html->tableCells($data,
    array('style'=>'color:#000099; background-color:#DDDDFF'),
    array('style'=>'color:#006600; background-color:#DDFFDD'),
    false
);
?>
</table>