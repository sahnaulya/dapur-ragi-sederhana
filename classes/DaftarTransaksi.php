<?php
abstract class DaftarTransaksi
{
    public $isi = [];                                        

    public function __construct($dataAwal = [])              
    {
        $this->isi = $dataAwal;        
    }
    public function tambah($nama, $jumlah, $tanggal = null)                  
    {
        $this->isi[] = [                                     
            'nama'    => $nama,                    
            'jumlah'  => $jumlah,
            'tanggal' => $tanggal ?: date('Y-m-d'),                      
        ];
    }

    public function kosong()                      
    {
        return empty($this->isi);                           
    }
    abstract public function ambil();               
}
