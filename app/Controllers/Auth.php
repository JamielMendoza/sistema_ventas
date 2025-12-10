<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Usuario_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    public function login() {
        // Si ya está logueado → redirigir
        if ($this->session->userdata('usuario_id')) {
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }

    public function login_post() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $usuario = $this->Usuario_model->getByUsername($username);

        if ($usuario && password_verify($password, $usuario->password)) {

            $this->session->set_userdata([
                'usuario_id' => $usuario->id,
                'username'   => $usuario->username,
                'rol'        => $usuario->rol
            ]);

            redirect('dashboard');
        } else {
            $data['error'] = "Usuario o contraseña incorrectos.";
            $this->load->view('auth/login', $data);
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
