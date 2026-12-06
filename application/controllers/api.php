<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Api extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->model('api_model');
	}

	public function eaushadi($patient_id)
	{
		$key = (string) $this->config->item('eaushadi_api_key');
		$sent = (string) $this->input->get_request_header('X-Api-Key', TRUE);
		if (!$this->session->userdata('logged_in') && ($key === '' || !hash_equals($key, $sent))) {
			show_error('Unauthorized', 401);
			return;
		}
    echo json_encode($this->api_model->get_data_aushadi($patient_id));
  }
}
