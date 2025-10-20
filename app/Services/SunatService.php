<?php

namespace App\Services;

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

class SunatService
{
  public function getSee(Company $company)
  {
    $certificatePath = storage_path('app/' . $company->certificate_path);

    if (!file_exists($certificatePath)) {
      throw new \Exception('No se encontró el certificado');
    }

    $certificate = file_get_contents($certificatePath);

    $see = new See();
    $see->setCertificate($certificate);
    $see->setService(SunatEndpoints::FE_BETA);
    $see->setClaveSOL($company->ruc, $company->sol_user, $company->sol_pass);

    return $see;
  }

  public function getClient()
  {
    return (new Client())
      ->setTipoDoc('6')
      ->setNumDoc('20000000001')
      ->setRznSocial('EMPRESA X');
  }

  public function getCompany()
  {
    return (new GreenterCompany())
      ->setRuc('20123456789')
      ->setRazonSocial('GREEN SAC')
      ->setNombreComercial('GREEN')
      ->setAddress($this->getAddress());
  }

  public function getAddress()
  {
    return (new Address())
      ->setUbigueo('150101')
      ->setDepartamento('LIMA')
      ->setProvincia('LIMA')
      ->setDistrito('LIMA')
      ->setUrbanizacion('-')
      ->setDireccion('Av. Villa Nueva 221')
      ->setCodLocal('0000'); // Codigo de establecimiento asignado por SUNAT, 0000 por defecto.
  }

  public function getDetails()
  {
    return [
      (new SaleDetail())
        ->setCodProducto('P001')
        ->setUnidad('NIU')
        ->setCantidad(1)
        ->setDescripcion('Producto 1')
        ->setMtoValorUnitario(100.00)
        ->setMtoValorVenta(100.00)
        ->setMtoBaseIgv(100.00)
        ->setPorcentajeIgv(18.00)
        ->setIgv(18.00)
        ->setTipAfeIgv('10') // Afecto - Catalog. 07
        ->setTotalImpuestos(18.00)
        ->setMtoPrecioUnitario(118.00),

      // agregar más detalles si es necesario
    ];
  }

  public function getLegends()
  {
    return [
      (new Legend())
        ->setCode('1000')
        ->setValue('SON DOSCIENTOS TREINTA Y SEIS CON 00/100 SOLES'),
    ];
  }

  public function getInvoice()
  {
    return (new Invoice())
      ->setUblVersion('2.1')
      ->setTipoOperacion('0101') // Venta - Catalog. 51
      ->setTipoDoc('01') // Factura - Catalog. 01 
      ->setSerie('F001')
      ->setCorrelativo('1')
      ->setFechaEmision(new DateTime('2020-08-24 13:05:00-05:00')) // Zona horaria: Lima
      ->setFormaPago(new FormaPagoContado()) // FormaPago: Contado
      ->setTipoMoneda('PEN') // Sol - Catalog. 02
      ->setCompany($this->getCompany())
      ->setClient($this->getClient())
      ->setMtoOperGravadas(100.00)
      ->setMtoIGV(18.00)
      ->setTotalImpuestos(18.00)
      ->setValorVenta(100.00)
      ->setSubTotal(118.00)
      ->setMtoImpVenta(118.00)
      ->setDetails($this->getDetails())
      ->setLegends($this->getLegends());
  }

  public function handleResponse($result)
  {
    $response['success'] = $result->isSuccess();
    // Verificamos que la conexión con SUNAT fue exitosa.
    if (!$response['success']) {
      $response['error'] = [
        'code' => $result->getError()->getCode(),
        'message' => $result->getError()->getMessage(),
      ];
      return $response;
    }

    $cdr = $result->getCdrResponse();

    $response['cdrResponse'] = [
      'code' => $cdr->getCode(),
      'description' => $cdr->getDescription(),
      'cdrZip' => base64_encode($result->getCdrZip()),
      'notes' => array_map(function ($note) {
        return [
          'code' => $note->getCode(),
          'message' => $note->getMessage(),
        ];
      }, $cdr->getNotes()),
    ];
    return $response;
  }
}
