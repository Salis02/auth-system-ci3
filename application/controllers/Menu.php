<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_user();
    }
    public function index()
    {
        $data['title'] = 'Menu Management';
        $data['user'] = $this->db->get_where('users', [
            'email' => $this->session->userdata('email')
        ])->row_array();
        $data['menu'] = $this->db->get('user_menu')->result_array();

        $this->form_validation->set_rules(
            'menu',
            'Menu',
            'required|trim',
            [
                'required' => 'Kolom %s wajib diisi!',
            ]
        );

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('menu/index', $data);
            $this->load->view('templates/footer');
        } else {
            $this->db->insert('user_menu', [
                'menu' => $this->input->post('menu')
            ]);
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Great!</strong> The new menu was added!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
            );
            redirect('menu');
        }
    }

    public function submenu()
    {
        $data['title'] = 'Sub Menu Management';
        $data['user'] = $this->db->get_where('users', [
            'email' => $this->session->userdata('email')
        ])->row_array();

        $this->load->model('Menu_model', 'menu');
        $data['subMenu'] = $this->menu->getSubMenu();

        $data['menu'] = $this->db->get('user_menu')->result_array();

        $this->form_validation->set_rules(
            'title',
            'title',
            'required',
        );
        $this->form_validation->set_rules('menu_id', 'Menu', 'required');
        $this->form_validation->set_rules('url', 'url', 'required');
        $this->form_validation->set_rules('icon', 'icon', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('menu/submenu', $data);
            $this->load->view('templates/footer');
        } else {
            $data = [
                'title' => htmlspecialchars($this->input->post('title')),
                'menu_id' => htmlspecialchars($this->input->post('menu_id')),
                'url' => htmlspecialchars($this->input->post('url')),
                'icon' => htmlspecialchars($this->input->post('icon')),
                'is_active' => htmlspecialchars($this->input->post('is_active'))
            ];
            $this->db->insert('user_sub_menu', $data);
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Great!</strong> The new sub menu was added!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
            );
            redirect('menu/submenu');
        }
    }

    public function editmenu($id)
    {
        // Cek apakah ID valid
        $menu = $this->db->get_where('user_menu', ['id' => $id])->row_array();
        if (!$menu) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Menu not found!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>'
            );
            redirect('menu');
        }

        // Data untuk view
        $data['title'] = 'Edit Menu';
        $data['user'] = $this->db->get_where('users', [
            'email' => $this->session->userdata('email')
        ])->row_array();
        $data['menu'] = $menu;

        // Validasi form
        $this->form_validation->set_rules(
            'menu',
            'Menu',
            'required|trim|alpha_numeric_spaces',
            [
                'required' => 'Kolom %s wajib diisi!',
                'alpha_numeric_spaces' => 'Kolom %s hanya boleh berisi huruf, angka, dan spasi.'
            ]
        );

        // Jika form belum disubmit / gagal validasi
        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('menu/editmenu', $data); // buat view baru
            $this->load->view('templates/footer');
        } else {

            $submenus = $this->db->get_where('user_sub_menu', ['menu_id' => $id])->result_array();
            if ($submenus) {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            Cannot edit menu because it has submenus linked.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>'
                );
                redirect('menu');
            }
            $menuName = htmlspecialchars($this->input->post('menu'));

            $this->db->set('menu', $menuName);
            $this->db->where('id', $id);
            $this->db->update('user_menu');

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Menu has been updated.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>'
            );
            redirect('menu');
        }
    }


    public function deletemenu($id)
    {
        // Pastikan ID ada dan valid
        $menu = $this->db->get_where('user_menu', ['id' => $id])->row_array();

        if (!$menu) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Menu not found or already deleted!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>'
            );
            redirect('menu');
        }

        $submenus = $this->db->get_where('user_sub_menu', ['menu_id' => $id])->result_array();
        if ($submenus) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            Cannot delete menu because it has submenus linked.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>'
            );
            redirect('menu');
        }

        // Hapus menu
        $this->db->delete('user_menu', ['id' => $id]);

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Deleted!</strong> The menu "' . htmlspecialchars($menu['menu']) . '" has been removed.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>'
        );
        redirect('menu');
    }
}
