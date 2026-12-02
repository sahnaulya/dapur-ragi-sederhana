<?php
class Persediaan                      
{
    public $bahan;   
    public $produk;  


    public function __construct($bahan = null, $produk = null)  
    {

        $this->bahan = $bahan ?? [                         
            'Tepung'  => 0,
            'Gula'    => 0,
            'Mentega' => 0,
            'Keju'    => 0,
        ];

        $this->produk = $produk ?? [                         
            'Roti manis'   => 0,
            'Roti mentega' => 0,
            'Roti keju'    => 0,
        ];
    }

  
    public function tambahBahan($nama, $jumlah)            
    {
        if (!isset($this->bahan[$nama])) {                   
            throw new Exception('Bahan tidak ditemukan.');   
        }
        $this->bahan[$nama] += $jumlah;                 
    }
    public function produksi($nama, $jumlah, $resep)      
    {
        if (!isset($resep[$nama])) {                       
            throw new Exception('Resep produk tidak ditemukan.');
        }
        foreach ($resep[$nama] as $namaBahan => $takaran) {  
            $butuh = $takaran * $jumlah;                    
            if ($this->bahan[$namaBahan] < $butuh) {        
                throw new Exception("$namaBahan kurang! Butuh $butuh g, tersedia {$this->bahan[$namaBahan]} g.");
            }
        }

        foreach ($resep[$nama] as $namaBahan => $takaran) { 
            $this->bahan[$namaBahan] -= $takaran * $jumlah;  
        }
        $this->produk[$nama] += $jumlah;                    
    }


    public function jual($nama, $jumlah)                
    {
        if (!isset($this->produk[$nama]) || $this->produk[$nama] < $jumlah) {
            throw new Exception('Stok roti tidak cukup untuk dijual.');
        }
        $this->produk[$nama] -= $jumlah;                 
    }

    public function tambahProduk($nama, $jumlah)       
    {
        if (isset($this->produk[$nama])) {                 
            $this->produk[$nama] += $jumlah;                
        }
    }
}
