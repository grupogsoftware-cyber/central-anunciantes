<?php

class Super_Input extends CI_Input {

	public function is_post() {
		return ($_SERVER['REQUEST_METHOD'] === 'POST');
	}

}
