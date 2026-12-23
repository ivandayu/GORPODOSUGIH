<?php

namespace App\Controllers;

use App\Models\LapanganModel;

class Lapangan extends BaseController
{
    public function index()
    {
        $model = new LapanganModel();
        $data['lapangan'] = $model->findAll();

        return view('lapangan/index', $data);
    }
}