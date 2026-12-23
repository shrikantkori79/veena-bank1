<?php
	$dirname="user_photo/".$_GET['bracod'].$_GET['usenam'].'.png';
	$file_display=array('jpg','jpeg','png','gif');
	if(@file_get_contents($dirname)==false)
		echo 'Directory\'',$dirname,'\ not found!';
	else
	{
		$dir_contents=scandir($dirname);
		foreach($dir_contents as $file)
		{
			$file_type=strtolower(end((explode('.',$file))));
			if($file!=='.' && $file!=='..' && in_array($file_type,$file_display)==true)
			{
				/* echo '<img class="img-circle" style="width:150px; height:80px; float:left;margin-left:20px" 
				src="',$dirname,'/',$file,'" alt="',$file,'"/>'; */
				echo $dirname.'/'.$file;
			}
		}
	}
?>