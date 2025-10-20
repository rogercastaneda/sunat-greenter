<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Greenter\Model\Client\Client;
use Greenter\Model\Company\Address;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\SaleDetail;
use Greenter\Model\Sale\Legend;
use Greenter\Model\Company\Company as GreenterCompany;
use DateTime;
use Greenter\Model\Sale\FormaPagos\FormaPagoContado;
use Illuminate\Http\Request;
use Greenter\Ws\Services\SunatEndpoints;
use Greenter\See;
use Illuminate\Support\Facades\Storage;
use App\Services\SunatService;
use Greenter\Report\XmlUtils;

class CompanyController extends Controller
{
    //
    public function index()
    {
        $company = Company::first();

        $sunatService = new SunatService();

        $see = $sunatService->getSee($company);


        // ahora definimos el comprobante
        // ejemplo tomado de la pagina de Greenter 
        // pero adaptado a nuestro servicio SunatService

        $invoice = $sunatService->getInvoice();

        $result = $see->send($invoice);

        $xml = $see->getFactory()->getLastXml();

        $response = [
            'xml' => $xml,
            'hash' => (new XmlUtils())->getHashSign($xml),
            'sunatResponse' => $sunatService->handleResponse($result)
        ];

        return response()->json($response, 200);
    }
}
