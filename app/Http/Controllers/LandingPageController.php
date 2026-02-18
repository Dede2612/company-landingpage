<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class LandingPageController extends Controller
{
    // URL API lokal Anda (sesuaikan port-nya)
    protected $apiUrl = 'http://localhost:8000/api';

    public function index()
    {
        // Mengambil data dari 3 endpoint sekaligus
        $employees = Http::get("{$this->apiUrl}/employees")->json();
        $departments = Http::get("{$this->apiUrl}/departments")->json();
        $projects = Http::get("{$this->apiUrl}/projects")->json();

        $stats = [
            'total_karyawan' => $employees['meta']['total'] ?? 0,
            'total_divisi'   => $departments['meta']['total'] ?? 0,
            'total_proyek'   => $projects['total'] ?? 0, // ProjectController menggunakan pagination default Laravel
        ];

        return view('home', compact('stats'));
    }

    public function dataKaryawan()
    {
        $response = Http::get("{$this->apiUrl}/employees", ['per_page' => 50])->json();
        $employees = $response['data'];
        return view('karyawan', compact('employees'));
    }

    public function dataProyek()
    {
        $response = Http::get("{$this->apiUrl}/projects")->json();
        $projects = $response['data']; // Mengambil array data dari pagination
        return view('project', compact('projects'));
    }
}
