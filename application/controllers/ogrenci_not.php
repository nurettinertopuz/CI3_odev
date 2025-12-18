<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ogrenci_not extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('not_model');
        $this->load->library('form_validation');
        $this->load->helper(array('url', 'form'));
        $this->load->database();
    }

    public function index() 
    {
        $data['notlar'] = $this->not_model->get_all_notlar();
        $this->load->view('not_formu', $data);
    }

    public function kaydet()
    {
        $this->form_validation->set_rules('ogrenci_adi', 'Ogrenci Adi', 'required|trim|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('ders_adi', 'Ders Adi', 'required|trim');
        $this->form_validation->set_rules('vize', 'Vize Notu', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('final', 'Final Notu', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');

        $this->form_validation->set_message('required', '{field} alani zorunludur.');
        $this->form_validation->set_message('min_length', '{field} en az {param} karakter olmalidir.');
        $this->form_validation->set_message('max_length', '{field} en fazla {param} karakter olmalidir.');
        $this->form_validation->set_message('numeric', '{field} sayisal bir deger olmalidir.');
        $this->form_validation->set_message('greater_than_equal_to', '{field} {param} veya daha buyuk olmalidir.');
        $this->form_validation->set_message('less_than_equal_to', '{field} {param} veya daha kucuk olmalidir.');

        if ($this->form_validation->run() == FALSE) {
            $data['notlar'] = $this->not_model->get_all_notlar();
            $this->load->view('not_formu', $data);
        } else {
            $vize = (float)$this->input->post('vize');
            $final = (float)$this->input->post('final');
            $gecme_notu = ($vize * 0.40) + ($final * 0.60);

            $data = array(
                'ogrenci_adi' => $this->input->post('ogrenci_adi'),
                'ders_adi'    => $this->input->post('ders_adi'),
                'vize'        => $vize,
                'final'       => $final,
                'gecme_notu'  => $gecme_notu
            );

            $this->not_model->insert_not($data);
            redirect('ogrenci_not');
        }
    }

    public function sil($id)
    {
        $this->not_model->delete_not($id);
        redirect('ogrenci_not');
    }
}
