<?php
	function output_to_json($current, $result){
		$current->output->set_content_type('application/json');
		$current->output->set_output(json_encode($result));		
	}
	
	function generate_random_keys($length) 
	{ 
		$random = "";

		$data = "AbcDE123IJKLMN67QRSTUVWXYZ"; 
		$data .= "aBCdefghijklmn123opq45rs67tuv89wxyz"; 
		$data .= "0FGH45OP89"; 
		$maxIndex = strlen($data) - 1;

		for ($i = 0; $i < $length; $i++) 
		{ 
			$random .= $data[random_int(0, $maxIndex)]; 
		}

		return $random; 
	}
	
	function read_default_styles($filename)
	{
		$filestring = file_get_contents($filename);
		$filearray = explode("\n", (string) $filestring);

		return $filearray;
	}
