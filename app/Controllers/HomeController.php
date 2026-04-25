<?php 

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KatalogModel;

class HomeController extends BaseController 
{
    // Halaman Welcome (Landing Page)
    public function welcome()
    {
        return view('welcome_message');
    }

    // Halaman Katalog / Portfolio
    public function index() 
    {
        $model = new KatalogModel();
        
        // Ambil semua data
        $data['katalog'] = $model->orderBy('id', 'DESC')->findAll();
        
        // Ambil kategori unik untuk tombol filter (Gamis, Kemeja, dll)
        $data['kategori_list'] = $model->distinct()->findColumn('kategori');
        
        return view('home', $data); // Pastikan view-nya bernama 'home.php'
    }
}