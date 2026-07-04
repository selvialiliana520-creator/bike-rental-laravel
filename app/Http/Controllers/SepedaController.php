<?php

namespace App\Http\Controllers;

class SepedaController extends Controller
{
    private $sepeda = [

        [
            'id'=>1,
            'nama'=>'Polygon MTB',
            'harga'=>'Rp25.000/hari',
            'status'=>'Tersedia',
            'gambar'=>'https://images.unsplash.com/photo-1541625602330-2277a4c46182?w=600'
        ],

        [
            'id'=>2,
            'nama'=>'BMX United',
            'harga'=>'Rp20.000/hari',
            'status'=>'Disewa',
            'gambar'=>'https://images.unsplash.com/photo-1511994298241-608e28f14fde?w=600'
        ],

        [
            'id'=>3,
            'nama'=>'Pacific Lipat',
            'harga'=>'Rp30.000/hari',
            'status'=>'Tersedia',
            'gambar'=>'https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?w=600'
        ],

        [
            'id'=>4,
            'nama'=>'United MTB',
            'harga'=>'Rp22.000/hari',
            'status'=>'Tersedia',
            'gambar'=>'https://images.unsplash.com/photo-1541625602330-2277a4c46182?w=600'
        ],

        [
            'id'=>5,
            'nama'=>'Road Bike X',
            'harga'=>'Rp35.000/hari',
            'status'=>'Disewa',
            'gambar'=>'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=600'
        ],

        [
            'id'=>6,
            'nama'=>'Mountain Bike Pro',
            'harga'=>'Rp40.000/hari',
            'status'=>'Tersedia',
            'gambar'=>'https://images.unsplash.com/photo-1517649763962-0c623066013b?w=600'
        ],

        [
            'id'=>7,
            'nama'=>'Sepeda Anak',
            'harga'=>'Rp15.000/hari',
            'status'=>'Tersedia',
            'gambar'=>'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=600'
        ],

        [
            'id'=>8,
            'nama'=>'BMX Freestyle',
            'harga'=>'Rp28.000/hari',
            'status'=>'Disewa',
            'gambar'=>'https://images.unsplash.com/photo-1511994298241-608e28f14fde?w=600'
        ],

        [
            'id'=>9,
            'nama'=>'Sepeda Lipat Mini',
            'harga'=>'Rp18.000/hari',
            'status'=>'Tersedia',
            'gambar'=>'https://images.unsplash.com/photo-1559348349-86f1f65817fe?w=600'
        ],

        [
            'id'=>10,
            'nama'=>'City Bike',
            'harga'=>'Rp24.000/hari',
            'status'=>'Tersedia',
            'gambar'=>'https://images.unsplash.com/photo-1505705694340-019e1e335916?w=600'
        ],

        [
            'id'=>11,
            'nama'=>'Polygon Road',
            'harga'=>'Rp38.000/hari',
            'status'=>'Disewa',
            'gambar'=>'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=600'
        ],

        [
            'id'=>12,
            'nama'=>'Adventure Bike',
            'harga'=>'Rp45.000/hari',
            'status'=>'Tersedia',
            'gambar'=>'https://images.unsplash.com/photo-1541625602330-2277a4c46182?w=600'
        ]

    ];

    public function home()
    {
        return view('home');
    }

    public function list()
    {
        return view('list',[
            'sepeda'=>$this->sepeda
        ]);
    }

    public function detail($id)
    {
        foreach($this->sepeda as $s){

            if($s['id']==$id){

                return view('detail',[
                    'sepeda'=>$s
                ]);
            }
        }

        abort(404);
    }
}