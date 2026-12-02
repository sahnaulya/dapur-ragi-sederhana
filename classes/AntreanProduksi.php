

<?php
class AntreanProduksi extends DaftarTransaksi                
{
    public function ambil()                             
    {
        return array_shift($this->isi);  
    }
}
