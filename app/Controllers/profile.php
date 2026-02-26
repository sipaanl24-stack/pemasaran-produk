<?php 
namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Profile - TIBRA HARDWARE',
            'session' => $session
        ];

        return view('profile_view', $data);
    }

    public function update()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
    
        $userId     = $session->get('id_user');
        $userModel  = new UserModel();
    
        // Ambil data dari form
        $fullname = $this->request->getPost('fullname');
        $email    = $this->request->getPost('email');
        $phone    = $this->request->getPost('phone');
        $address  = $this->request->getPost('address');
    
        // Validasi email tidak duplikat (kecuali milik sendiri)
        $existingEmail = $userModel->where('email', $email)->where('id_user !=', $userId)->first();
        if ($existingEmail) {
            return redirect()->to('/profile')->with('message', 'Email sudah digunakan oleh akun lain.');
        }
    
        // Siapkan data untuk update
        $updateData = [
            'fullname'    => $fullname,
            'email'       => $email,
            'no_telepon'  => $phone,
            'address'     => $address
        ];
    
        // Cek jika ingin mengganti password
        $newPassword = $this->request->getPost('new_password');
        if (!empty($newPassword)) {
            $currentPassword = $this->request->getPost('current_password');
            $confirmPassword = $this->request->getPost('confirm_password');
    
            $user = $userModel->find($userId);
            if (!$user || !password_verify($currentPassword, $user['password'])) {
                return redirect()->to('/profile')->with('message', 'Password saat ini salah.');
            }
    
            if ($newPassword !== $confirmPassword) {
                return redirect()->to('/profile')->with('message', 'Konfirmasi password tidak cocok.');
            }
    
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }
    
        // Simpan perubahan
        $userModel->update($userId, $updateData);
    
        // Update session
        $session->set([
            'fullname'   => $fullname,
            'email'      => $email,
            'no_telepon' => $phone,
            'address'    => $address
        ]);
    
        return redirect()->to('/profile')->with('message', 'Profil berhasil diperbarui!');
    }
    

}
