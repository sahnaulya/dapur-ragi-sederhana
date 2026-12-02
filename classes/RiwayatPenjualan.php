

<?php
class RiwayatPenjualan extends DaftarTransaksi                
{

    public function ambil()                                  
    {
        return array_pop($this->isi); 
    }
}
