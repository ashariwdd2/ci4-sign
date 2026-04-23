<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ReportModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController extends BaseController
{
    public function index()
    {
        //
    }

    public function read()
    {
        $model = new ReportModel();
        $data['report'] = $model->findAll();
        return view('dash/report', $data);
    }

    public function create()
    {
        return view('dash/create');
    }

    public function store(): ResponseInterface
    {
        $model = new ReportModel();

        $reportData = [
            'report_name'   => $this->request->getPost('report_name'),
            'description'   => $this->request->getPost('description'),
            'signature_data'=> $this->request->getPost('signature_data'),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
            'user_id'      => session()->get('user_id'),
        ];

        $model->insert($reportData);

        session()->setFlashdata('success', 'Report created successfully.');
        return redirect()->to('/dashboard');
    }

    public function generatepdf(){
        $model = new ReportModel();
        $reports = $model->getReportsWithUsernames();

        $data = [
            'reports'   => $reports,
            'base_path' => FCPATH, // <— penting untuk gambar
        ];

        $html = view('dash/report_pdf', $data);

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $dompdf->stream('laporan_pemeriksaan.pdf', ['Attachment' => false]);
    }
}
