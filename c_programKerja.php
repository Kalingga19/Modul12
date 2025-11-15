<?php
    require_once "m_programKerja.php";
    require_once "Auth.php";

    class c_programKerja {
        private $model;
        public $message = '';

        public function __construct() {
            $this->model = new m_programKerja();
        }

        public function invoke() {
            $action = isset($_GET['action']) ? $_GET['action'] : 'list';

            if (in_array($action, ['add', 'insert', 'edit', 'update', 'delete', 'confirm_delete'])) {
                if (!Auth::isKepalaDepartemen()) {
                    header("Location: index.php?msg=forbidden");
                    exit;
                }
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if ($action === 'insert') {
                    $nomor = trim($_POST['nomorProgram'] ?? '');
                    $nama  = trim($_POST['namaProgram'] ?? '');
                    $surat = trim($_POST['suratKeterangan'] ?? '');
                    if ($this->model->insert($nomor, $nama, $surat)) {
                        header("Location: index.php?action=list&msg=inserted");
                        exit;
                    } else {
                        $this->message = "Gagal menambahkan data.";
                    }
                } elseif ($action === 'update' && isset($_POST['old_nomorProgram'])) {
                    $old_id = (int)$_POST['old_nomorProgram'];
                    $nomor = trim($_POST['nomorProgram'] ?? '');
                    $nama  = trim($_POST['namaProgram'] ?? '');
                    $surat = trim($_POST['suratKeterangan'] ?? '');
                    if ($this->model->update($old_id, $nomor, $nama, $surat)) {
                        header("Location: index.php?action=list&msg=updated");
                        exit;
                    } else {
                        $this->message = "Gagal mengupdate data.";
                    }
                } elseif ($action === 'confirm_delete' && isset($_POST['nomorProgram'])) {
                    $id = (int)$_POST['nomorProgram'];
                    if ($this->model->delete($id)) {
                        header("Location: index.php?action=list&msg=deleted");
                        exit;
                    } else {
                        $this->message = "Gagal menghapus data.";
                    }
                }
            }

            if ($action == 'delete') {
                $nomor = $_GET['nomorProgram'];
                $deleteData = $this->model->getById($nomor);

                if ($deleteData) {
                    include "v_programKerjaDelete.php";
                } else {
                    echo "Data tidak ditemukan.";
                }
                return;
            }

            if ($action === 'add') {
                include "v_programKerjaTambah.php";
                return;
            } else if ($action == 'edit') {
                $nomor = $_GET['nomorProgram'];
                $editData = $this->model->getById($nomor);

                if ($editData) {
                    include "v_programKerjaEdit.php";
                } else {
                    echo "Data tidak ditemukan.";
                }
                return;
            } else {
                $proker = $this->model->getAll();
                $msg = $_GET['msg'] ?? '';
                include "v_programKerja.php";
                return;
            }
        }
    }
?>