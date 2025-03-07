<?php 
namespace App\Core;
class Parking{
    private $ingreso='';
    private $salida='';
    private $reserva = '';
    private $id_est='';
    private $id_vehi='';
    private $total_pagar='';
    private $id_pago='';
    public function __construct($ingreso,$salida,$reserva,$id_est,$id_vehi,$total_pagar,$id_pago){
        $this->ingreso=$ingreso;
        $this->salida=$salida;
        $this->reserva=$reserva;
        $this->id_est=$id_est;
        $this->id_vehi=$id_vehi;
        $this->total_pagar=$total_pagar;
        $this->id_pago=$id_pago;
    }
    public function Show(){
        return $this->ingreso.' '.$this->salida.' '.$this->reserva.' '.$this->id_est.' '.$this->id_vehi.' '.$this->total_pagar.' '.$this->id_pago;
    }
    public function toArray(){
        return [
            'ingreso'=>$this->ingreso,
            'salida'=>$this->salida,
            'reserva'=>$this->reserva,
            'id_est'=>$this->id_est,
            'id_vehi'=>$this->id_vehi,
            'total_pagar'=>$this->total_pagar,
            'id_pago'=>$this->id_pago
        ];
    }
}